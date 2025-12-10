<?php

namespace App\Jobs;

use App\Models\Comment;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Bus\Queueable;
use App\Helpers\ExchangeRateHelper;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\MTSync\Real\MTRealAccount;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class InternalTransferCashAccountJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    protected $transaction;

    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction;

        $this->onQueue(config('queue.connections.database.queue_transaction'));
    }

    public $tries = 1;

    public function handle(): void
    {
        $transaction = $this->transaction;

        if (site_config('hedging_automation', $transaction->application?->affiliateWebsite?->name) !== 'true') {
            return;
        }

        $transaction->refresh();

        Log::channel('metatrader')->info('start internal transfer cash account job', [
            'ID' => $transaction->id,
            'Sender' => $transaction->senderMtAccount?->login,
            'Receiver' => $transaction->recMtAccount?->login,
            'Amount' => $transaction->req_amount,
        ]);

        if ($transaction->status != '0') {
            Log::channel('metatrader')->notice("Transaction {$transaction->id}: status is not 0");

            return;
        }

        // change transaction status to processing
        $transaction->status = Transaction::STATUS_PROCESSING;
        $transaction->save();

        $reqAmount = $transaction->req_amount;
        $senderMtAccount = $transaction->senderMtAccount;
        $recMtAccount = $transaction->recMtAccount;

        if ($senderMtAccount->mtGroup->account_type === 'cash') {
            $user = $transaction->recMtAccount->application->mainUser;
        } elseif ($recMtAccount->mtGroup->account_type === 'cash') {
            $user = $transaction->senderMtAccount->application->mainUser;
        } else {
            return;
        }

        $transactionType = 'internal_transfer';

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
                $this->failTransaction('Cannot get exchange rate for ' . $reqCurrencyCode . ' to ' . $recCurrencyCode . ' currency.');

                return;
            }

            $reCAmount = $exchangeRate['data']['net_amount'];

            Log::channel('metatrader')->info("Transaction {$transaction->id}: Exchange rate for {$reqCurrencyCode} to {$recCurrencyCode} is {$exchangeRate['data']['exchange_rate']}");
        } else {
            $reCAmount = $reqAmount;
        }

        if ($reqAmount > 25000) {
            $this->failTransaction('The client requests to withdraw more than 25,000 USD');

            return;
        }

        if ($senderMtAccount->mtGroup->account_type != 'cash') {
            // except if sender is cash account
            $userFlag = $user->application->latestFlag;
            if ($userFlag) {
                $this->failTransaction('The account exhibits suspicious trading behavior, which the Hedging/Payment team marks as a red flag');

                return;
            }

            // except if sender is cash account
            if ($this->hasExceededWithdrawalLimit($user->application_id, 1, $transactionType, 3)) {
                $this->failTransaction('Client\'s third withdrawal within the last 24 hours');

                return;
            }

            // except if sender is cash account
            if ($this->hasExceededWithdrawalLimit($user->application_id, 7, $transactionType, 7)) {
                $this->failTransaction('The client\'s seventh withdrawal within the last 7 working days');

                return;
            }

            // except if sender is cash account
            $totalProfit = MTRealAccount::accountsTotalProfit($user->application_id);
            $totalDeposits = Transaction::totalDeposits($user->application_id);

            if ($totalProfit > ($totalDeposits * 0.2)) {
                $this->failTransaction('The client\'s profit exceeds 20% of the total portal deposits');

                return;
            }

            if ($totalProfit > 10000) {
                $this->failTransaction('The client\'s profit exceeds 10,000 USD across all accounts');

                return;
            }
        }

        // execute transfer
        $senderPlatformName = strtoupper($senderMtAccount->mtGroup->tradingPlatform->name);
        $receiverPlatformName = strtoupper($recMtAccount->mtGroup->tradingPlatform->name);

        $fromComment = 'To ' . $recMtAccount->login . ' #' . $receiverPlatformName;
        $conductFreeMargin = $senderMtAccount->mtGroup->account_type === 'cash';

        Log::channel('metatrader')->info("Transaction {$transaction->id}: Withdraw from {$senderMtAccount->login} Amount: $reqAmount");
        $withdrawResponse = TransactionService::mtWithdraw($this->transaction->sender_mt_account_id, $reqAmount, $fromComment, $conductFreeMargin);

        if ($withdrawResponse['status'] !== 'success') {
            $this->failTransaction($withdrawResponse['message']);

            return;
        }

        $withdrawTicketNumber = $withdrawResponse['ticket'];
        $toComment = 'From ' . $senderMtAccount->login . ' #' . $senderPlatformName . ' #' . $withdrawTicketNumber;

        Log::channel('metatrader')->info("Transaction {$transaction->id}: Deposit to {$recMtAccount->login} Amount: $reCAmount");
        $depositResponse = TransactionService::mtDeposit($this->transaction->rec_mt_account_id, $reCAmount, $toComment);

        if ($depositResponse['status'] !== 'success') {
            $this->failTransaction($depositResponse['message']);
            $refundComment = 'Refund #' . $senderPlatformName . ' #' . $withdrawTicketNumber;

            Log::channel('metatrader')->warning("Transaction {$transaction->id}: Refund to {$senderMtAccount->login} Amount: {$reqAmount}");

            $refundResponse = TransactionService::mtDeposit($this->transaction->sender_mt_account_id, $reqAmount, $refundComment);
            if ($refundResponse['status'] !== 'success') {
                Log::channel('metatrader')->error("Transaction {$transaction->id}: Refund failed: {$refundResponse['message']}");
            } else {
                Log::channel('metatrader')->info("Transaction {$transaction->id}: Refund success");
            }

            return;
        }

        $this->transaction->rec_amount = $reCAmount;
        $this->transaction->rec_currency = $recCurrency->id;
        $this->transaction->status = Transaction::STATUS_APPROVED;
        $this->transaction->save();

        $this->addComment('Execution is progressing automatically without manual intervention.');

        Log::channel('metatrader')->info("Transaction {$transaction->id}: Internal transfer cash account job completed");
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
        Log::channel('metatrader')->notice("Transaction {$this->transaction->id} failed: $comment");

        Comment::query()->create([
            'comment' => $comment,
            'model_id' => $this->transaction->id,
            'model_type' => Transaction::class,
            'admin_user_id' => $this->transaction->user_id,
            'action_type' => Comment::ACTION_TYPE_COMMENT,
        ]);
    }
}
