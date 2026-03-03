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

class HedgingAutomaticWithdrawJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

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
        if (site_config('hedging_automation', $this->transaction->application?->affiliateWebsite?->name) !== 'true') {
            return;
        }

        $this->transaction->refresh();

        if ($this->transaction->status != Transaction::STATUS_PENDING) {
            Log::channel('tx_automation')->notice("Transaction {$this->transaction->id}: skipping the automation, status is {$this->transaction->status}");

            return;
        }

        if ($this->transaction->role_id != $this->initialRoleId) {
            Log::channel('tx_automation')->notice("Transaction {$this->transaction->id}: skipping the automation, role was manually changed from {$this->initialRoleId} to {$this->transaction->role_id}");

            return;
        }

        $updated = Transaction::query()
            ->where('id', $this->transaction->id)
            ->where('status', Transaction::STATUS_PENDING)
            ->update(['status' => Transaction::STATUS_PROCESSING]);

        if (!$updated) {
            Log::channel('tx_automation')->notice("Transaction {$this->transaction->id}: skipping, status changed before processing");

            return;
        }

        try {
            $amount = array_key_exists('amount', $this->request)
                ? $this->request['amount']
                : $this->request['transfer_amount'];

            resolve(HedgingAutomationService::class)->evaluate(
                transaction: $this->transaction,
                amount: $amount,
                currencyId: $this->request['currency'] ?? null
            );
        } catch (Throwable $exception) {
            Log::channel('tx_automation')->error("Transaction {$this->transaction->id}: Unexpected exception: {$exception->getMessage()}");

            $this->transaction->status = Transaction::STATUS_PENDING;
            $this->transaction->save();

            Comment::query()->create([
                'comment' => 'Unexpected error: '.$exception->getMessage(),
                'model_id' => $this->transaction->id,
                'model_type' => Transaction::class,
                'admin_user_id' => $this->transaction->user_id,
                'action_type' => Comment::ACTION_TYPE_COMMENT,
            ]);
        }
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
            $this->transaction->status = Transaction::STATUS_PENDING;
            $this->transaction->save();

            Comment::query()->create([
                'comment' => 'Automation job failed: '.$exception->getMessage(),
                'model_id' => $this->transaction->id,
                'model_type' => Transaction::class,
                'admin_user_id' => $this->transaction->user_id,
                'action_type' => Comment::ACTION_TYPE_COMMENT,
            ]);
        }
    }
}
