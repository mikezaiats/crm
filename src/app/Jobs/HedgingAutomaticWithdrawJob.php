<?php

namespace App\Jobs;

use App\Helpers\ExchangeRateHelper;
use App\Models\Application;
use App\Models\Comment;
use App\Models\Currency;
use App\Models\MTSync\Real\MTRealAccount;
use App\Models\Role;
use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class HedgingAutomaticWithdrawJob implements ShouldQueue, ShouldDispatchAfterCommit
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     */
    public $isCashAccount;

    public $transaction;

    public $request;

    public function __construct($request, $transaction, $isCashAccount = false)
    {
        $this->request = $request;

        $this->transaction = $transaction;

        $this->isCashAccount = $isCashAccount;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $transaction = $this->transaction;
        $user = $transaction->user;
        $isCashAccount = $this->isCashAccount;
        $request = $this->request;

        if (site_config('hedging_automation', $transaction->application?->affiliateWebsite?->name) != 'true') {
            return;
        }

        $amount = array_key_exists('amount', $request) ? $request['amount'] : $request['transfer_amount'];
        $transactionType = $isCashAccount ? 'internal_transfer' : 'withdraw';

        // The account exhibits suspicious trading behavior, which will be marked with a red flag by the Hedging team.
        $userFlag = $user->application->latestFlag;
        if ($userFlag) {
            return;
        }

        if (array_key_exists('currency', $request)) {
            $currency_code = Currency::query()->where('id', $request['currency'])->value('code');
            $net_amount_ex = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $amount,
                'from_currency' => $currency_code,
                'to_currency' => 'USD',
            ]);

            if ($net_amount_ex['status'] != 'success') {
                return;
            }

            $amount = $net_amount_ex['data']['net_amount'];
        }

        // The client requests to withdraw more than 25,000 USD
        if ($amount > 25000) {
            return;
        }

        // client's third withdrawal within the last 24 hours
        $userWithdrawTransactions = Transaction::clientLastTransactions($user->application_id, 1, $transactionType);
        if ($userWithdrawTransactions->count() >= 3) {
            return;
        }

        // The agent commission exceeds 1,000 USD
        if (!$isCashAccount) {
            $appType = Application::isAppType('agent', $user);
            if ($appType && $amount > 1000) {
                return;
            }
        }

        // The client's seventh withdrawal within the last 7 working days
        $userWithdrawTransactions = Transaction::clientLastTransactions($user->application_id, 7, $transactionType);
        if ($userWithdrawTransactions->count() >= 7) {
            return;
        }

        // If the client profit 20% from the total portal deposits
        $totalProfit = MTRealAccount::accountsTotalProfit($user->application_id);
        $totalDeposits = Transaction::totalDeposits($user->application_id);

        if ($totalProfit > ($totalDeposits * 0.2)) {
            return;
        }

        // If the client profit more than 10,000 USD for all accounts
        if ($totalProfit > 10000) {
            return;
        }

        // move the transaction to the jr-payment-analyst
        $role_id = Role::query()->where('name', 'jr-payment-analyst')->value('id');

        $transaction->update([
            'role_id' => $role_id,
        ]);

        Comment::query()->create([
            'comment' => 'Hedging Automation: Transaction moved automatically to jr-payment-analyst',
            'model_id' => $transaction->id,
            'model_type' => Transaction::class,
            'admin_user_id' => $user->id,
            'action_type' => Comment::ACTION_TYPE_COMMENT,
        ]);
    }
}
