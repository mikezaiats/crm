<?php

namespace App\Jobs;

use App\Helpers\ExchangeRateHelper;
use App\Models\Comment;
use App\Models\ErrorLog;
use App\Models\Transaction;
use App\Services\HedgingAutomation\HedgingAutomationService;
use App\Services\TransactionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class InternalTransferCashAccountJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    protected $transaction;

    /**
     * The role_id at job creation time, used to detect manual reassignments.
     * If the role has changed since job creation, we skip the automation
     * to avoid overriding manual team assignments (e.g., forwarding to CX).
     */
    protected ?int $initialRoleId;

    public $tries = 1;

    /**
     * Kill the job after 2 minutes if it is still running — prevents a hung
     * external API call (exchange rate, MT) from blocking the worker process
     * and stalling all other transactions behind it in the queue.
     * Must be less than uniqueFor() (300s) so the unique lock is still held on kill.
     */
    public $timeout = 120;

    /**
     * Unique key per transaction — prevents duplicate jobs being queued
     * for the same transaction.
     */
    public function uniqueId(): string
    {
        return (string) $this->transaction->id;
    }

    /**
     * Lock TTL in seconds — auto-releases the unique lock if the job
     * crashes (OOM/SIGKILL) before it can release it normally.
     */
    public function uniqueFor(): int
    {
        return 300;
    }

    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction;
        $this->initialRoleId = $transaction->role_id;

        $this->onQueue(config('queue.queues_names.web.transaction'));
    }

    public function handle(): void
    {
        $transaction = $this->transaction;

        if (site_config('hedging_automation', $transaction->application?->affiliateWebsite?->name) !== 'true') {
            return;
        }

        $transaction->refresh();

        Log::channel('tx_automation')->info('start internal transfer cash account job', [
            'ID' => $transaction->id,
            'Sender' => $transaction->senderMtAccount?->login,
            'Receiver' => $transaction->recMtAccount?->login,
            'Amount' => $transaction->req_amount,
        ]);

        if ($transaction->status !== Transaction::STATUS_PENDING) {
            Log::channel('tx_automation')->notice("Transaction {$transaction->id}: skipping, status is {$transaction->status}");

            return;
        }

        if ($transaction->role_id !== $this->initialRoleId) {
            Log::channel('tx_automation')->notice("Transaction {$transaction->id}: skipping, role was manually changed from {$this->initialRoleId} to {$transaction->role_id}");

            return;
        }

        // Atomic update to processing - prevents race condition with admin actions
        $updated = Transaction::query()
            ->where('id', $transaction->id)
            ->where('status', Transaction::STATUS_PENDING)
            ->update(['status' => Transaction::STATUS_PROCESSING]);

        if (!$updated) {
            Log::channel('tx_automation')->notice("Transaction {$transaction->id}: skipping, status changed before processing");

            return;
        }

        // From here the transaction is STATUS_PROCESSING. Any uncaught exception
        // must roll it back to PENDING so it doesn't get stuck.
        try {
            $reqAmount = $transaction->req_amount;
            $senderMtAccount = $transaction->senderMtAccount;
            $recMtAccount = $transaction->recMtAccount;

            $recCurrency = $recMtAccount->mtGroup->currency;
            $reqCurrencyCode = $transaction->reqCurrency->code;
            $recCurrencyCode = $recCurrency->code;

            // do exchange rate to get usd amount
            if ($reqCurrencyCode !== $recCurrencyCode) {
                $exchangeRate = ExchangeRateHelper::getExchangeRate([
                    'transfer_amount' => $reqAmount,
                    'from_currency' => $reqCurrencyCode,
                    'to_currency' => $recCurrencyCode,
                ]);

                if ($exchangeRate['status'] !== 'success') {
                    $this->failTransaction('Cannot get exchange rate for '.$reqCurrencyCode.' to '.$recCurrencyCode.' currency.');

                    return;
                }

                $recAmount = $exchangeRate['data']['net_amount'];

                Log::channel('tx_automation')->info("Transaction {$transaction->id}: Exchange rate for {$reqCurrencyCode} to {$recCurrencyCode} is {$exchangeRate['data']['exchange_rate']}");
            } else {
                $recAmount = $reqAmount;
            }

            $shouldBePending = false;

            try {
                // Instantiate the checker and processor for the automation
                $shouldBePending = resolve(HedgingAutomationService::class)->evaluate(
                    transaction: $this->transaction,
                    amount: $recAmount,
                    currencyId: $recCurrency->id,
                );
            } catch (Throwable $exception) {
                ErrorLog::query()->create([
                    'user_id' => $this->transaction->application->user_id,
                    'application_id' => $this->transaction->application_id,
                    'table_name' => 'InternalTransferCashAccountJob > HedgingAutomationService',
                    'error' => $exception->getMessage(),
                    'ip_address' => ip_address(),
                    'request' => json_encode($this->transaction->toArray(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                ]);

                $this->failTransaction('Automation evaluation failed.');

                return;
            }

            if ($shouldBePending) {
                return;
            }

            // execute transfer
            $senderPlatformName = strtoupper($senderMtAccount->mtGroup->tradingPlatform->name);
            $receiverPlatformName = strtoupper($recMtAccount->mtGroup->tradingPlatform->name);

            $fromComment = 'To '.$recMtAccount->login.' #'.$receiverPlatformName;
            $conductFreeMargin = $senderMtAccount->mtGroup->account_type === 'cash';

            Log::channel('tx_automation')->info("Transaction {$transaction->id}: Withdraw from {$senderMtAccount->login} Amount: $reqAmount");
            $withdrawResponse = TransactionService::mtWithdraw($this->transaction->sender_mt_account_id, $reqAmount, $fromComment, $conductFreeMargin);

            if ($withdrawResponse['status'] !== 'success') {
                $this->failTransaction($withdrawResponse['message']);

                return;
            }

            $withdrawTicketNumber = $withdrawResponse['ticket'];
            $toComment = 'From '.$senderMtAccount->login.' #'.$senderPlatformName.' #'.$withdrawTicketNumber;

            Log::channel('tx_automation')->info("Transaction {$transaction->id}: Deposit to {$recMtAccount->login} Amount: $recAmount");
            $depositResponse = TransactionService::mtDeposit($this->transaction->rec_mt_account_id, $recAmount, $toComment);

            if ($depositResponse['status'] !== 'success') {
                $this->failTransaction($depositResponse['message']);
                $refundComment = 'Refund #'.$senderPlatformName.' #'.$withdrawTicketNumber;

                Log::channel('tx_automation')->warning("Transaction {$transaction->id}: Refund to {$senderMtAccount->login} Amount: {$reqAmount}");

                $refundResponse = TransactionService::mtDeposit($this->transaction->sender_mt_account_id, $reqAmount, $refundComment);
                if ($refundResponse['status'] !== 'success') {
                    Log::channel('tx_automation')->error("Transaction {$transaction->id}: Refund failed: {$refundResponse['message']}");
                } else {
                    Log::channel('tx_automation')->info("Transaction {$transaction->id}: Refund success");
                }

                return;
            }

            $this->transaction->rec_amount = $recAmount;
            $this->transaction->rec_currency = $recCurrency->id;
            $this->transaction->status = Transaction::STATUS_APPROVED;
            $this->transaction->save();

            $this->addComment('Execution is progressing automatically without manual intervention.');

            Log::channel('tx_automation')->info("Transaction {$transaction->id}: Internal transfer cash account job completed");
        } catch (Throwable $exception) {
            Log::channel('tx_automation')->error("Transaction {$transaction->id}: Unexpected exception: {$exception->getMessage()}");
            $this->failTransaction('Unexpected error: '.$exception->getMessage());
        }
    }

    private function failTransaction(string $comment): void
    {
        $this->transaction->status = Transaction::STATUS_PENDING;
        $this->transaction->save();

        $this->addComment($comment);
    }

    private function hasExceededWithdrawalLimit(int $applicationId, int $days, string $transactionType, int $limit): bool
    {
        return Transaction::clientLastTransactions($applicationId, $days, $transactionType)->count() >= $limit;
    }

    private function addComment(string $comment): void
    {
        Log::channel('tx_automation')->notice("Transaction {$this->transaction->id} failed: $comment");

        Comment::query()->create([
            'comment' => $comment,
            'model_id' => $this->transaction->id,
            'model_type' => Transaction::class,
            'admin_user_id' => $this->transaction->user_id,
            'action_type' => Comment::ACTION_TYPE_COMMENT,
        ]);
    }

    /**
     * Called by Laravel on any job failure, including $timeout kills.
     * Ensures the transaction is never left stuck in STATUS_PROCESSING.
     */
    public function failed(Throwable $exception): void
    {
        Log::channel('tx_automation')->error("Transaction {$this->transaction->id}: job failed — {$exception->getMessage()}");

        $this->transaction->refresh();

        if ($this->transaction->status === Transaction::STATUS_PROCESSING) {
            $this->failTransaction('Automation job failed: '.$exception->getMessage());
        }
    }
}
