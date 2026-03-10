<?php

namespace App\Services\HedgingAutomation\Rules\IB;

use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Helpers\QueryHelper;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class IBRebateToNetDepositRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'partnership-product';

    private const THRESHOLD = 0.7;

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
        $referredClientIds = $this->queryHelper->getReferredClientApplicationIds($applicationId);

        if (empty($referredClientIds)) {
            return false;
        }

        $ibAccounts = $this->queryHelper->getMtAccounts($applicationId);

        if (empty($ibAccounts['mt4']) && empty($ibAccounts['mt5'])) {
            return false;
        }

        $totalRebates = $this->queryHelper->getCommissionTotalAmount($ibAccounts);
        $netDeposits = $this->queryHelper->calculateNetDepositsForClients($referredClientIds);

        if ($netDeposits <= 0) {
            return false;
        }

        if ($totalRebates > ($netDeposits * self::THRESHOLD)) {
            return $this->fail(self::ASSIGNEE_ROLE, 'IB rebates exceed 70% of referred clients net deposits');
        }

        return false;
    }
}
