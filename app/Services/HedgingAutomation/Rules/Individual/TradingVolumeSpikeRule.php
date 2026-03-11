<?php

namespace App\Services\HedgingAutomation\Rules\Individual;

use App\Models\MtAccount;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\MTSync\Real\MT5Deal;
use App\Models\MTSync\Real\MTRealAccount;
use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class TradingVolumeSpikeRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'partnership-product';

    private const VOLUME_SPIKE_THRESHOLD = 2.0;

    private const MT_CONNECTION = 'meta_trader_real';

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        $affWebsiteName = $user->application?->affiliateWebsite->name ?? null;
        $hasMtConfig = site_config('mt_statistics', $affWebsiteName);

        if ($hasMtConfig === 'no') {
            return false;
        }

        $mtAccounts = MtAccount::query()
            ->realAccounts()
            ->where('application_id', $user->application_id)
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

        $pgsql = config('database.connections.' . self::MT_CONNECTION . '.driver') === 'pgsql';
        $volume = $pgsql ? 'volume::numeric' : 'volume';

        $last24HVolume = 0;
        if (! empty($mt5MetaIds)) {
            $last24HVolume += MT5Deal::query()
                ->whereIn('account_id', $mt5MetaIds)
                ->whereIn('action', [0, 1])
                ->where('time', '>=', now()->subHours(24))
                ->selectRaw("SUM({$volume}) as total")
                ->value('total') ?? 0;
        }
        if (! empty($mt4MetaIds)) {
            $last24HVolume += MT4Trade::query()
                ->whereIn('account_id', $mt4MetaIds)
                ->whereIn('action', [0, 1])
                ->where('open_time', '>=', now()->subHours(24))
                ->selectRaw("SUM({$volume}) as total")
                ->value('total') ?? 0;
        }

        $thirtyDayVolume = 0;
        if (! empty($mt5MetaIds)) {
            $thirtyDayVolume += MT5Deal::query()
                ->whereIn('account_id', $mt5MetaIds)
                ->whereIn('action', [0, 1])
                ->where('time', '>=', now()->subDays(30))
                ->where('time', '<', now()->subHours(24))
                ->selectRaw("SUM({$volume}) as total")
                ->value('total') ?? 0;
        }
        if (! empty($mt4MetaIds)) {
            $thirtyDayVolume += MT4Trade::query()
                ->whereIn('account_id', $mt4MetaIds)
                ->whereIn('action', [0, 1])
                ->where('open_time', '>=', now()->subDays(30))
                ->where('open_time', '<', now()->subHours(24))
                ->selectRaw("SUM({$volume}) as total")
                ->value('total') ?? 0;
        }

        $averageDailyVolume = $thirtyDayVolume / 29;

        if ($averageDailyVolume <= 0) {
            return false;
        }

        if ($last24HVolume > ($averageDailyVolume * self::VOLUME_SPIKE_THRESHOLD)) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Last 24-hour trading volume exceeds 200% of 30-day average');
        }

        return false;
    }
}
