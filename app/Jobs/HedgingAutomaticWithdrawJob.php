<?php

namespace App\Jobs;

use App\Models\Comment;
use App\Models\Transaction;
use App\Services\HedgingAutomation\HedgingAutomationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;
use App\Traits\TracksJobMemory;

class HedgingAutomaticWithdrawJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    public $isCashAccount;

    public $transaction;

    public $request;

    public $tries = 1;

    public $timeout = 120;

    protected ?int $initialRoleId;

    public function uniqueId(): string
    {
        return (string) $this->transaction->id;
    }

    public function uniqueFor(): int
    {
        return 300;
    }

    /**
     * Create a new job instance.
     */
    public function __construct($request, $transaction, $isCashAccount = false)
    {
        $this->request = $request;
        $this->transaction = $transaction;
        $this->isCashAccount = $isCashAccount;
        $this->initialRoleId = $transaction->role_id;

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

            if (site_config('hedging_automation', $transaction->application?->affiliateWebsite?->name) !== 'true') {
                return;
            }

            $transaction->refresh();

            if ($transaction->status != Transaction::STATUS_PENDING) {
                Log::channel('tx_automation')->notice("Transaction {$transaction->id}: skipping the automation, status is {$transaction->status}");

                return;
            }

            if ($transaction->role_id != $this->initialRoleId) {
                Log::channel('tx_automation')->notice("Transaction {$transaction->id}: skipping the automation, role was manually changed from {$this->initialRoleId} to {$transaction->role_id}");

                return;
            }

            $transaction->status = Transaction::STATUS_PROCESSING;
            $transaction->save();

            try {
                $amount = array_key_exists('amount', $this->request)
                    ? $this->request['amount']
                    : $this->request['transfer_amount'];

                resolve(HedgingAutomationService::class)->evaluate(
                    transaction: $transaction,
                    amount: $amount,
                    currencyId: $this->request['currency'] ?? null
                );
            } catch (Throwable $exception) {
                Log::channel('tx_automation')->error("Transaction {$transaction->id}: Unexpected exception: {$exception->getMessage()}");

                $transaction->status = Transaction::STATUS_PENDING;
                $transaction->save();

                $this->addComment('Unexpected error: '.$exception->getMessage());
            }
        } finally {
            $this->stopMemoryTracking();
        }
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
        $transaction = $this->transaction;

        Log::channel('tx_automation')->error("Transaction {$transaction->id}: job failed — {$exception->getMessage()}");

        $transaction->refresh();

        if ($transaction->status === Transaction::STATUS_PROCESSING) {
            $transaction->status = Transaction::STATUS_PENDING;
            $transaction->save();

            $this->addComment('Automation job failed: '.$exception->getMessage());
        }
    }
}
