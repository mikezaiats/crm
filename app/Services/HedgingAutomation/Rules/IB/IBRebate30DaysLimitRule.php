<?php

namespace App\Services\HedgingAutomation\Rules\IB;

use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Helpers\QueryHelper;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class IBRebate30DaysLimitRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'partnership-product';

    private const LIMIT_USD = 10000;

    private QueryHelper $queryHelper;

    public function __construct()
    {
        $this->queryHelper = new QueryHelper();
    }

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        $affWebsiteName = $user->application?->affiliateWebsite->name ?? null;
        $hasMtConfig = site_config('mt_statistics', $affWebsiteName);

        if ($hasMtConfig === 'no') {
            return false;
        }

        $applicationId = $user->application_id;
        $ibAccounts = $this->queryHelper->getMtAccounts($applicationId);

        if (empty($ibAccounts['mt4']) && empty($ibAccounts['mt5'])) {
            return false;
        }

        $totalRebates = $this->queryHelper->getCommissionTotalAmount(
            $ibAccounts,
            now()->subDays(30),
            now()
        );

        if ($totalRebates > self::LIMIT_USD) {
            return $this->fail(self::ASSIGNEE_ROLE, 'IB rebates exceed $10,000 USD in last 30 days');
        }

        return false;
    }
}
