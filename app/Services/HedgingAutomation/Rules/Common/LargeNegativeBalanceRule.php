<?php

namespace App\Services\HedgingAutomation\Rules\Common;

use App\Models\MtAccount;
use App\Models\MTSync\Real\MTRealAccount;
use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class LargeNegativeBalanceRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'hedging';

    private const NEGATIVE_BALANCE_THRESHOLD_USD = 5000;

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        $affWebsiteName = $user->application?->affiliateWebsite->name ?? null;
        $hasMtConfig = site_config('mt_statistics', $affWebsiteName);

        if ($hasMtConfig === 'no') {
            return false;
        }

        if ($transactionType === 'internal_transfer') {
            $applicationId = $transaction->senderMtAccount->application_id;
        } else {
            $applicationId = $transaction->application_id;
        }

        $mtAccounts = MtAccount::query()
            ->realAccounts()
            ->where('application_id', $applicationId)
            ->pluck('id')
            ->toArray();

        $pgsql = config('database.connections.meta_trader_real.driver') === 'pgsql';
        $balanceExpr = $pgsql ? 'balance::numeric' : 'balance';

        $hasLargeNegativeBalance = MTRealAccount::query()
            ->whereIn('mt_account_id', $mtAccounts)
            ->whereRaw("{$balanceExpr} < 0")
            ->whereRaw("ABS({$balanceExpr}) > ?", [self::NEGATIVE_BALANCE_THRESHOLD_USD])
            ->exists();

        if ($hasLargeNegativeBalance) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Account has negative balance exceeding $5,000 USD');
        }

        return false;
    }
}
