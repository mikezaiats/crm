<?php

namespace App\Services\HedgingAutomation\Rules\Individual;

use App\Models\MtAccount;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\MTSync\Real\MT5Deal;
use App\Models\MTSync\Real\MTRealAccount;
use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class HighVolumePerDepositRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'hedging';

    private const TRADING_VOLUME_PER_DEPOSIT_THRESHOLD = 10;

    private const MT_CONNECTION = 'meta_trader_real';

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        $affWebsiteName = $user->application?->affiliateWebsite->name ?? null;
        $hasMtConfig = site_config('mt_statistics', $affWebsiteName);

        if ($hasMtConfig === 'no') {
            return false;
        }

        $applicationId = $user->application_id;
        $totalDeposits = Transaction::totalDeposits($applicationId);

        if ($totalDeposits <= 0) {
            return false;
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

        $pgsql = config('database.connections.' . self::MT_CONNECTION . '.driver') === 'pgsql';
        $volume = $pgsql ? 'volume::numeric' : 'volume';
        $totalVolume = 0;

        if (! empty($mt5MetaIds)) {
            $totalVolume += MT5Deal::query()
                ->whereIn('account_id', $mt5MetaIds)
                ->whereIn('action', [0, 1])
                ->selectRaw("SUM({$volume}) as total")
                ->value('total') ?? 0;
        }

        if (! empty($mt4MetaIds)) {
            $totalVolume += MT4Trade::query()
                ->whereIn('account_id', $mt4MetaIds)
                ->whereIn('action', [0, 1])
                ->selectRaw("SUM({$volume}) as total")
                ->value('total') ?? 0;
        }

        $volumePerThousand = ($totalVolume / $totalDeposits) * 1000;

        if ($volumePerThousand > self::TRADING_VOLUME_PER_DEPOSIT_THRESHOLD) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Trading volume exceeds 10 lots per $1,000 deposited');
        }

        return false;
    }
}
