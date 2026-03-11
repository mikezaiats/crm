<?php

namespace App\Services\HedgingAutomation\Rules\Common;

use App\Models\MTSync\Real\MTRealAccount;
use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class MaxProfitRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'hedging';

    private const MAX_PROFIT_USD = 10000;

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

        $totalProfit = MTRealAccount::accountsTotalProfit($applicationId);

        if ($totalProfit > self::MAX_PROFIT_USD) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Total realized profit exceeds $10,000 USD.');
        }

        return false;
    }
}
