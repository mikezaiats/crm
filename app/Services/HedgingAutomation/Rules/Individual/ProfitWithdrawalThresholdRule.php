<?php

namespace App\Services\HedgingAutomation\Rules\Individual;

use App\Models\MTSync\Real\MTRealAccount;
use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class ProfitWithdrawalThresholdRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'hedging';

    private const PROFIT_WITHDRAWAL_THRESHOLD_USD = 1000;

    private const PROFIT_PERCENTAGE_THRESHOLD = 0.2;

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        $affWebsiteName = $user->application?->affiliateWebsite->name ?? null;
        $hasMtConfig = site_config('mt_statistics', $affWebsiteName);

        if ($hasMtConfig === 'no') {
            return false;
        }

        $applicationId = $user->application_id;

        if ($amount < self::PROFIT_WITHDRAWAL_THRESHOLD_USD) {
            return false;
        }

        $totalProfit = MTRealAccount::accountsTotalProfit($applicationId);
        $totalDeposits = Transaction::totalDeposits($applicationId);

        if ($totalProfit > ($totalDeposits * self::PROFIT_PERCENTAGE_THRESHOLD)) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Profit exceeds 20% of deposits and withdrawal >= $1,000 USD.');
        }

        return false;
    }
}
