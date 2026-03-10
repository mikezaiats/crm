<?php

namespace App\Services\HedgingAutomation\Rules\IB;

use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Helpers\QueryHelper;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class IBCommission24HRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'partnership-product';

    private const IB_MAX_COMMISSION_TRANSACTIONS_24H = 500;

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

        $count = $this->queryHelper->getCommissionTransactionCount(
            $ibAccounts,
            now()->subHours(24),
            now()
        );

        if ($count > self::IB_MAX_COMMISSION_TRANSACTIONS_24H) {
            return $this->fail(self::ASSIGNEE_ROLE, 'IB received more than 500 commission transactions within 24 hours');
        }

        return false;
    }
}
