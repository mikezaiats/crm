<?php

namespace App\Services\HedgingAutomation\Rules\IB;

use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Helpers\QueryHelper;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class IBScalpingVolumeRule extends BaseHedgingRule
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

        $totalVolume = $this->queryHelper->getTradingVolume($clientsMetaIds, 7);
        $scalpingVolume = $this->queryHelper->getScalpingVolume($clientsMetaIds, 7);

        if ($totalVolume <= 0) {
            return false;
        }

        if (($scalpingVolume / $totalVolume) > self::SCALPING_PERCENTAGE_THRESHOLD) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Referred clients scalping activity exceeds 30% of total volume');
        }

        return false;
    }
}
