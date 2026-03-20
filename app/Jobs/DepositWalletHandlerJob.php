<?php

namespace App\Jobs;

use App\Models\Comment;
use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use App\Models\TransactionType;
use App\Traits\ManafIntegration;
use App\Helpers\ExchangeRateHelper;
use App\Services\TransactionService;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use App\Libraries\Manaf\AccountsTransfer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use stdClass;
use App\Traits\TracksJobMemory;

class DepositWalletHandlerJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use ManafIntegration;
    use TracksJobMemory;

    public $tries = 1;

    public $timeout = 180;

    /**
     * Create a new job instance.
     */
    public function __construct(public $transaction, public $recMtAccount = null, public $amount = null)
    {
        $this->onQueue(config('queue.queues_names.web.transaction'));
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->startMemoryTracking();
        try {
            $transaction = $this->transaction;
            $amount = $this->amount;

            $user = $transaction->user;
            $application = $transaction->application;
            $appWallet = $application->mainAppWallet;
            $mtWallet = $application->appMtWallet;

            // Selected MetaTrader account
            $recMtAccount = $this->recMtAccount;
            $recCurrencyCode = $recMtAccount?->mtGroup?->currency?->code;
            $receiverPlatformName = $recMtAccount?->mtGroup->tradingPlatform?->name;
            $withdrawStatus = null;
            $withdrawResult = null;
            if ($appWallet) {
                $withdrawStatus = TransactionService::walletWithdraw($appWallet, $amount);
            } elseif ($mtWallet) {
                $fromComment = 'To ' . $recMtAccount->login . ' #' . $receiverPlatformName;
                $withdrawResult = TransactionService::mtWithdraw($mtWallet->id, $amount, $fromComment);
                $withdrawStatus = $withdrawResult['status'] ?? null;
            }

            if ($withdrawStatus !== 'success') {
                $this->addComment('Auto withdraw from wallet failed');

                return;
            }

            // Currency conversion and final deposit to MT account
            $fromCurrency = $appWallet?->currency?->code ?? $mtWallet?->mtGroup?->currency?->code;

            $exchange = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $amount,
                'from_currency' => $fromCurrency,
                'to_currency' => $recCurrencyCode,
            ]);

            if ($exchange['status'] != 'success') {
                $this->addComment('Exchange rate retrieval failed: ' . ($exchange['message'] ?? 'Unknown error'));

                return;
            }

            $netAmount = $exchange['data']['net_amount'];
            $exchangeRate = $exchange['data']['exchange_rate'] ?? null;
            $transferComment = 'From ' . ($mtWallet ? $mtWallet->login : 'Wallet');

            $transferResult = TransactionService::mtDeposit($recMtAccount->id, $netAmount, $transferComment);
            if ($transferResult['status'] != 'success') {
                // Refund if MT deposit fails
                if ($appWallet) {
                    TransactionService::walletDeposit($appWallet, $amount);
                } elseif ($mtWallet) {
                    TransactionService::mtDeposit($mtWallet->id, $amount, 'Refund');
                }

                // add comment to transaction
                $this->addComment("Auto deposit to MetaTrader account {$recMtAccount->login} has failed: " . $transferResult['message'] ?? 'Unknown error');

                return;
            }

            $withdrawTypeId = TransactionType::query()->where('key', 'withdraw_from_wallet')->value('id');

            // create a new sub transaction record
            $subTransaction = Transaction::query()->create([
                'application_id' => $application->id,
                'user_id' => $user->id,
                'account_manager_id' => $user->application?->getAccountManager()?->id,
                'transaction_type_id' => $withdrawTypeId,
                'sender_mt_account_id' => $mtWallet?->id,
                'rec_mt_account_id' => $recMtAccount->id,
                'status' => Transaction::STATUS_APPROVED,
                'exchange_rate' => $exchangeRate,
                'req_amount' => $amount,
                'req_currency' => $appWallet?->currency?->id ?? $mtWallet?->mtGroup?->currency?->id,
                'rec_amount' => $netAmount,
                'rec_currency' => $recMtAccount?->mtGroup?->currency?->id,
                'role_id' => $user->role_id,
                'executed_by' => $user->id,
                'ip_address' => ip_address(),
                'comment' => isset($transferResult['ticket']) ? "MetaTrader Ticket No: {$transferResult['ticket']}" : null,
            ]);

            if ($application->isEligibleForManaf()) {
                $manafTxObj = new stdClass();
                $manafTxObj->transaction = $subTransaction;
                $manafTxObj->transactions_number = [
                    'withdraw' => $withdrawResult['ticket'] ?? null,
                    'deposit' => $transferResult['ticket'] ?? null,
                ];

                $this->integrationWithManaf(class: AccountsTransfer::class, object: $manafTxObj, method: 'transferByTradeNumbers');
            }
        } finally {
            $this->stopMemoryTracking();
        }
    }

    private function addComment($comment)
    {
        Comment::query()->create([
            'comment' => $comment,
            'model_id' => $this->transaction->id,
            'model_type' => Transaction::class,
            'admin_user_id' => $this->transaction->user_id,
            'action_type' => Comment::ACTION_TYPE_COMMENT,
        ]);
    }
}
