<?php

namespace App\Services\HedgingAutomation\Rules\Individual;

use App\Models\MtAccount;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\MTSync\Real\MT5Deal;
use App\Models\MTSync\Real\MTRealAccount;
use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class ExcessiveScalpingRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'hedging';

    private const SCALPING_TIME_THRESHOLD_MINUTES = 2;

    private const SCALPING_PERCENTAGE_THRESHOLD = 0.4;

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        $affWebsiteName = $user->application?->affiliateWebsite->name ?? null;
        $hasMtConfig = site_config('mt_statistics', $affWebsiteName);

        if ($hasMtConfig === 'no') {
            return false;
        }

        $applicationId = $user->application_id;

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

        $totalTrades = 0;
        $scalpingTradesCount = 0;

        if (! empty($mt5MetaIds)) {
            $totalTrades += MT5Deal::query()
                ->whereIn('account_id', $mt5MetaIds)
                ->whereIn('action', [0, 1])
                ->distinct('position_id')
                ->count('position_id');

            $scalpingTrades = MT5Deal::getScalpingTrades([
                'where_in_arr' => ['account_id' => $mt5MetaIds],
                'group_by' => 'position_id',
            ], self::SCALPING_TIME_THRESHOLD_MINUTES);

            $scalpingTradesCount += $scalpingTrades->count();
        }

        if (! empty($mt4MetaIds)) {
            $totalTrades += MT4Trade::query()
                ->whereIn('login', $mt4MetaIds)
                ->whereIn('action', [0, 1])
                ->where('close_time', '!=', MT4Trade::OPENED_TRADE_DATE)
                ->count();

            $scalpingTrades = MT4Trade::getScalpingTrades([
                'where_in_arr' => ['login' => $mt4MetaIds],
            ], self::SCALPING_TIME_THRESHOLD_MINUTES);

            $scalpingTradesCount += count($scalpingTrades);
        }

        if ($totalTrades <= 0) {
            return false;
        }

        $scalpingPercentage = $scalpingTradesCount / $totalTrades;

        if ($scalpingPercentage > self::SCALPING_PERCENTAGE_THRESHOLD) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Scalping exceeds 40% of total trades');
        }

        return false;
    }
}
