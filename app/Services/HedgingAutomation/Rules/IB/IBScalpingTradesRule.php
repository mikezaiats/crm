<?php

namespace App\Services\HedgingAutomation\Rules\IB;

use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Helpers\QueryHelper;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class IBScalpingTradesRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'partnership-product';

    private const SCALPING_PERCENTAGE_THRESHOLD = 0.3;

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

        $clientsMetaIds = $this->queryHelper->getMetaAccountIdForApplications($referredClientIds);

        if (empty($clientsMetaIds)) {
            return false;
        }

        $totalTrades = $this->queryHelper->getTotalTrades($clientsMetaIds);
        $scalpingTrades = $this->queryHelper->getScalpingTradesCount($clientsMetaIds);

        if ($totalTrades <= 0) {
            return false;
        }

        $percentage = $scalpingTrades / $totalTrades;

        if ($percentage > self::SCALPING_PERCENTAGE_THRESHOLD) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Scalping trades exceed 30% of all referred client trades');
        }

        return false;
    }
}
