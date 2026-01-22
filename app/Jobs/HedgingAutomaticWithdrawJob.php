<?php

namespace App\Jobs;

use App\Services\HedgingAutomation\HedgingAutomationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class HedgingAutomaticWithdrawJob implements ShouldDispatchAfterCommit, ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public $isCashAccount;

    public $transaction;

    public $request;

    /**
     * Create a new job instance.
     */
    public function __construct($request, $transaction, $isCashAccount = false)
    {
        $this->request = $request;
        $this->transaction = $transaction;
        $this->isCashAccount = $isCashAccount;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (!site_config('hedging_automation', $this->transaction->application?->affiliateWebsite?->name) == 'true') {
            return;
        }

        $amount = array_key_exists('amount', $this->request)
            ? $this->request['amount']
            : $this->request['transfer_amount'];

        // Instantiate the checker and processor for hedging automation
        resolve(HedgingAutomationService::class)->evaluate(
            transaction: $this->transaction,
            amount: $amount,
            currencyId: $this->request['currency'] ?? null
        );
    }
}
