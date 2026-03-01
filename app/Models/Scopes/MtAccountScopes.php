<?php

namespace App\Models\Scopes;

use App\Models\MTSync\Demo\MTDemoAccount;
use App\Models\MTSync\Real\MTRealAccount;
use Illuminate\Database\Eloquent\Builder;

trait MtAccountScopes
{
    public function scopeLogin($query, $login)
    {
        return $query->where('login', $login);
    }

    public function scopeRealAccounts(Builder $query)
    {
        return $query->whereHas('mtGroup', function ($u) {
            $u->where('account_type', 'real');
        });
    }

    public function scopeLogins($query, $logins)
    {
        return $query->whereIn('login', $logins);
    }

    public function scopeTraded($query, $from_date = null, $to_date = null)
    {
        $mt_real_accounts = MTRealAccount::query()
            ->select(['id' , 'mt_account_id'])
            ->whereNotNull('mt_account_id')
            ->whereDoesntHave('mt5Deals', function ($d) use ($from_date, $to_date) {
                $d->whereIn('action', [0, 1]);
                if ($from_date && $to_date) {
                    $d->where('time', '>=', $from_date)->where('time', '<=', $to_date);
                }
            })
            ->whereDoesntHave('mt4Trades', function ($t) use ($from_date, $to_date) {
                $t->whereIn('action', [0, 1]);
                if ($from_date && $to_date) {
                    $t->where('close_time', '>=', $from_date)->where('close_time', '<=', $to_date);
                }
            })
            ->toBase()
            ->pluck('mt_account_id')
            ->toArray();

        $mt_real_accounts = array_unique(array_filter($mt_real_accounts));

        return $query->whereIntegerInRaw('id', $mt_real_accounts ?? []);
    }

    public function scopeNotTraded($query)
    {
        $mt_real_accounts = MTRealAccount::query()
            ->select(['id' , 'mt_account_id'])
            ->whereNotNull('mt_account_id')
            ->doesntHave('mt5Deals')
            ->doesntHave('mt4Trades')
            ->toBase()
            ->pluck('mt_account_id')
            ->toArray();

        return $query->whereIntegerInRaw('id', $mt_real_accounts ?? []);
    }

    public function scopeHasOpenPositions($query, $demoFilter = null)
    {
        $mt_demo_accounts = [];

        $mt_real_accounts = MTRealAccount::query()
            ->select(['id','mt_account_id'])
            ->whereNotNull('mt_account_id')
            ->where(function ($q) {
                $q->whereHas('mt5Positions')->orWhereHas('mt4OpenPosition');
            })
            ->toBase()
            ->pluck('mt_account_id')
            ->toArray();

        if ($demoFilter) {
            $mt_demo_accounts = MTDemoAccount::query()
                ->select(['id','mt_account_id'])
                ->whereNotNull('mt_account_id')
                ->where(function ($q) {
                    $q->whereHas('mt5Positions')->orWhereHas('mt4OpenPosition');
                })
                ->toBase()
                ->pluck('mt_account_id')
                ->toArray();
        }

        return $query->where(function ($q) use ($mt_real_accounts, $mt_demo_accounts) {
            $q->whereIntegerInRaw('id', $mt_real_accounts ?? [])
                ->orWhereIntegerInRaw('id', $mt_demo_accounts ?? []);
        });
    }

    public function scopeHasTransaction($query)
    {
        return $query->where(function ($q) {
            $q->whereHas('transactionRecMtAccount')->orWhereHas('transactionSenderMtAccount');
        });
    }

    public function scopeUnderCxUser($query)
    {
        return $query->whereHas('application.appRelation.parentApplication.cellxpertApplication');
    }

    public function scopeAppStatus($query, $filter)
    {
        return $query->whereHas('application', function ($query) use ($filter) {
            $query->where($filter);
        });
    }

    public function scopeActiveAccount($query)
    {
        return $query->where(function ($h) {
            $h->where('hidden', 0);
        });
    }

    public function scopeDisabledAccount($query)
    {
        return $query->where(function ($h) {
            $h->Where('hidden', 1);
        });
    }

    public function scopeSharedGroupWithParentRelation($query)
    {
        return $query->join('app_relations', 'app_relations.child_app_id', '=', 'mt_accounts.application_id')
            ->whereColumn('mt_accounts.mt_group_id', 'mt_groups_shared.mt_group_id')
            ->whereColumn('app_relations.parent_app_id', 'mt_groups_shared.application_id')
            ->toBase();
    }

    public function scopeFilterByJscRules($query, $iso)
    {
        // Apply activeAccount only when NOT JSC
        $query->when($iso !== 'jo', function ($q) {
            $q->activeAccount();
        });

        // Apply mtGroup filter depending on JSC or not
        return $query->whereHas('mtGroup', function ($g) use ($iso) {
            if ($iso === 'jo') {
                $g->whereIn('account_type', ['real', 'agent', 'cash']);
            } else {
                $g->whereIn('account_type', ['real']);
            }
        });
    }
}
