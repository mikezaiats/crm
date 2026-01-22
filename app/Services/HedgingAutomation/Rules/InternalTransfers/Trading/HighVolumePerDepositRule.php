<?php

namespace App\Services\HedgingAutomation\Rules\InternalTransfers\Trading;

use App\Helpers\SqlFunctions;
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

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        $applicationId = $transaction->senderMtAccount->application_id;
        $totalDeposits = MTRealAccount::getTotalDeposits($applicationId);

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

        $totalVolume = 0;

        if (! empty($mt5MetaIds)) {
            $sql = SqlFunctions::for(MT5Deal::class);
            $volume = $sql->toNumeric('volume');
            $totalVolume += MT5Deal::query()
                ->whereIn('account_id', $mt5MetaIds)
                ->whereIn('action', ['0', '1'])
                ->where('entry', '1')
                ->selectRaw("SUM({$volume}) as total")
                ->value('total') ?? 0;
        }

        if (! empty($mt4MetaIds)) {
            $sql = SqlFunctions::for(MT4Trade::class);
            $volume = $sql->toNumeric('volume');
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
