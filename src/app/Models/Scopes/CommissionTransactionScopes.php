<?php

namespace App\Models\Scopes;

use App\Enums\MetaTrader4Enum;
use App\Enums\MetaTrader5Enum;
use App\Models\User;

trait CommissionTransactionScopes
{
    public function scopeReceiverType($query, $type)
    {
        return $query->where('commission_receiver', $type);
    }

    public function scopeTicket($query, $ticket_id)
    {
        return $query->where('ticket_id', $ticket_id);
    }

    public function scopeSymbol($query, $symbol)
    {
        return $query->whereHas('Symbol', function ($query) use ($symbol) {
            $query->where('name', 'LIKE', '%' . trim($symbol) . '%');
        });
    }

    public function scopeSecurity($query, $security)
    {
        return $query->where('security_id', '=', $security);
    }

    public function scopeCommission($query, $commission)
    {
        return $query->where('commission', trim($commission));
    }

    public function scopeClient($query, $client)
    {
        return $query->whereHas('mtAccount', function ($mt_account) use ($client) {
            $mt_account->whereHas('application', function ($application) use ($client) {
                if (is_numeric($client)) {
                    $application->where('id', $client);
                }

                $application->whereHas('mainUser', function ($u) use ($client) {
                    $u->name($client);
                });
            });
        });
    }

    public function scopeAgent($query, $agent)
    {
        return $query->whereHas('application', function ($application) use ($agent) {
            if (is_numeric($agent)) {
                $application->where('id', $agent);
            } else {
                $application->whereHas('mainUser', function ($u) use ($agent) {
                    $u->name($agent);
                });
            }
        });
    }

    public function scopeTradeVolume($query, $volume)
    {
        return $query->where('trade_volume', trim($volume));
    }

    public function scopeTradeTime($query, $from, $to)
    {
        return $query->whereBetween('trade_time', [$from, $to]);
    }

    public function scopeTradingPlatform($query, $platform_id)
    {
        return $query->whereRelation('tradingPlatform', 'id', $platform_id);
    }

    public function scopePaid($query, $paid)
    {
        return $query->where('paid', strtolower($paid) == 'yes');
    }

    public function scopeOrderType($query, $type)
    {
        return $query->where(function ($q) use ($type) {
            $order_type_mt4 = MetaTrader4Enum::DEAL_ACTION;
            $order_type_mt5 = MetaTrader5Enum::DEAL_ACTION;
            $q->where('order_type', array_search($type, $order_type_mt4))
                ->orWhere('order_type', array_search($type, $order_type_mt5));
        });
    }

    public function scopeLogins($query, $logins)
    {
        return $query->whereHas('mtAccount', function ($m) use ($logins) {
            $logins = array_map('trim', explode(',', $logins));
            $m->whereIn('login', $logins);
        });
    }

    public function scopeDirection($query, $direction)
    {
        if ($direction == 'direct') {
            $expression = '=';
        } else {
            $expression = '!=';
        }

        return $query->whereHas('mtAccount', function ($mtAccount) use ($expression) {
            $mtAccount->whereHas('application', function ($application) use ($expression) {
                $application->whereHas('appRelation', function ($relation) use ($expression) {
                    $relation->whereRaw("agent_app_id $expression parent_app_id");
                });
            });
        });
    }

    public function scopeEntry($query, $entry)
    {
        return $query->where('entry', $entry);
    }

    public function scopeCommissionTransactions($query, $app_id)
    {
        $user = User::query()->where('application_id', $app_id)->first();
        if ($user && $user->role) {
            if ($user->role->name == 'agent' && $user->can('access-commission-profit-report')) {
                return $query->where('agent_app_id', $app_id);
            }
        }

        return $query;
    }
}
