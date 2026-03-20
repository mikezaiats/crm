<?php

namespace App\Jobs;

use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;
use App\Traits\TracksJobMemory;

class InternalTransferHedgingJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    public function __construct(public $transaction, public $margin_check)
    {
        $this->onQueue(config('queue.queues_names.web.transaction'));
    }

    public $tries = 1;

    public $timeout = 180;

    public function handle()
    {
        $this->startMemoryTracking();
        try {
            $transaction = Transaction::query()
                ->with([
                    'senderMtAccount.mtGroup.tradingPlatform:id,name',
                    'recMtAccount.mtGroup.tradingPlatform:id,name',
                ])
                ->where('id', $this->transaction->id)
                ->first();

            if ($transaction->status != Transaction::STATUS_PROCESSING) {
                return;
            }

            $senderLogin = optional($transaction->senderMtAccount)->login;
            $receiverLogin = optional($transaction->recMtAccount)->login;

            if (!$senderLogin || !$receiverLogin) {
                $transaction->status = Transaction::STATUS_PENDING;
                $transaction->comment = 'Sender or Receiver metatrader accounts not found';
                $transaction->save();

                return;
            }

            $senderPlatform = strtoupper($transaction->senderMtAccount->mtGroup->tradingPlatform->name);
            $receiverPlatform = strtoupper($transaction->recMtAccount->mtGroup->tradingPlatform->name);

            // you have to withdraw from (transfer_from) account then deposit to (transfer_to) account
            $fromComment = 'To '.$receiverLogin.' #'.$receiverPlatform;
            $withdrawStatus = TransactionService::mtWithdraw($transaction->sender_mt_account_id, $transaction->req_amount, $fromComment, $this->margin_check);
            if ($withdrawStatus['status'] == 'success') {
                $withdrawTicketNumber = $withdrawStatus['ticket'];

                $toComment = 'From '.$senderLogin.' #'.$senderPlatform.' #'.$withdrawTicketNumber;
                $depositStatus = TransactionService::mtDeposit($transaction->rec_mt_account_id, $transaction->rec_amount, $toComment);
                if ($depositStatus['status'] == 'success') {
                    $transaction->status = Transaction::STATUS_APPROVED;

                    if ($transaction->comment == Transaction::TIME_LOCK_COMMENT) {
                        $transaction->comment = null;
                    }
                } else {
                    $transaction->status = Transaction::STATUS_PENDING;
                    $transaction->comment = $depositStatus['message'] ?? null;

                    // refund
                    $refundComment = 'Refund #'.$senderPlatform.' #'.$withdrawTicketNumber;
                    TransactionService::mtDeposit($transaction->sender_mt_account_id, $transaction->req_amount, $refundComment);
                }
            } else {
                $transaction->status = Transaction::STATUS_PENDING;
                $transaction->comment = $withdrawStatus['message'] ?? null;
            }

            $transaction->save();
        } finally {
            $this->stopMemoryTracking();
        }
    }

    /**
     * Called by Laravel on any job failure, including $timeout kills.
     * Ensures the transaction is never left stuck in STATUS_PROCESSING.
     */
    public function failed(Throwable $exception): void
    {
        Log::channel('tx_automation')->error("Transaction {$this->transaction->id}: InternalTransferHedgingJob failed — {$exception->getMessage()}");

        $transaction = Transaction::query()->find($this->transaction->id);

        if ($transaction && $transaction->status === Transaction::STATUS_PROCESSING) {
            $transaction->status = Transaction::STATUS_PENDING;
            $transaction->comment = 'Automation job failed: '.$exception->getMessage();
            $transaction->save();
        }
    }
}
