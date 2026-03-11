<?php

namespace App\Services\HedgingAutomation\Rules\IB;

use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Helpers\QueryHelper;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class HasVolumeSpikeForReferredClientsRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'hedging';

    private const VOLUME_SPIKE_THRESHOLD = 2.0;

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

        $recentVolume = $this->queryHelper->getTradingVolume($clientsMetaIds, 1);
        $historicalVolume = $this->queryHelper->getTradingVolume($clientsMetaIds, 29, 1);

        if ($historicalVolume <= 0) {
            return false;
        }

        if ($recentVolume >= ($historicalVolume * self::VOLUME_SPIKE_THRESHOLD)) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Referred clients trading volume spiked by 200% above average');
        }

        return false;
    }
}
