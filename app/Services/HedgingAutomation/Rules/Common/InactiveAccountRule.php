<?php

namespace App\Services\HedgingAutomation\Rules\Common;

use App\Models\MtAccount;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\MTSync\Real\MT5Deal;
use App\Models\MTSync\Real\MTRealAccount;
use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class InactiveAccountRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'partnership-product';

    private const INACTIVE_DAYS_THRESHOLD = 60;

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

        $accounts = MTRealAccount::query()
            ->whereIn('mt_account_id', $mtAccounts)
            ->get();

        if ($accounts->isEmpty()) {
            return false;
        }

        $mt4MetaIds = $accounts->where('trading_platform', 'mt4')->pluck('id')->toArray();
        $mt5MetaIds = $accounts->where('trading_platform', 'mt5')->pluck('id')->toArray();

        $hasRecentTrades = false;

        if (! empty($mt5MetaIds)) {
            $hasRecentTrades = MT5Deal::query()
                ->whereIn('account_id', $mt5MetaIds)
                ->where('time', '>=', now()->subDays(self::INACTIVE_DAYS_THRESHOLD))
                ->exists();
        }

        if (!$hasRecentTrades && ! empty($mt4MetaIds)) {
            $hasRecentTrades = MT4Trade::query()
                ->whereIn('account_id', $mt4MetaIds)
                ->where('open_time', '>=', now()->subDays(self::INACTIVE_DAYS_THRESHOLD))
                ->exists();
        }

        if (!$hasRecentTrades) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Account inactive (no trades) for more than 60 days');
        }

        return false;
    }
}
