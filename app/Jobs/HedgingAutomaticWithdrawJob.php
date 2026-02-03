<?php

namespace App\Jobs;

use App\Models\Transaction;
use App\Services\HedgingAutomation\HedgingAutomationService;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class HedgingAutomaticWithdrawJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public $isCashAccount;

    public $transaction;

    public $request;

    public $tries = 1;

    /**
     * The role_id at job creation time, used to detect manual reassignments.
     * If the role has changed since job creation, we skip the automation
     * to avoid overriding manual team assignments (e.g., forwarding to CX).
     */
    protected ?int $initialRoleId;

    /**
     * Create a new job instance.
     */
    public function __construct($request, $transaction, $isCashAccount = false)
    {
        $this->request = $request;
        $this->transaction = $transaction;
        $this->isCashAccount = $isCashAccount;
        $this->initialRoleId = $transaction->role_id;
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

        $amount = array_key_exists('amount', $this->request)
            ? $this->request['amount']
            : $this->request['transfer_amount'];

        resolve(HedgingAutomationService::class)->evaluate(
            transaction: $this->transaction,
            amount: $amount,
            currencyId: $this->request['currency'] ?? null
        );
    }
}
