<?php

namespace App\Policies;

use App\Models\MtAccount;
use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class GroupPolicy
{
    use HandlesAuthorization;

    public function access_update_leverage(User $user, MtAccount $mtAccount)
    {
        $today_orders = Order::query()->where('mt_account_id', $mtAccount->id)
            ->whereHas('orderType', function ($o) {
                $o->where('key', 'update_account_leverage');
            })
            ->whereDate('created_at', today())
            ->status('1')
            ->count();

        $orders_within_30_day = Order::query()->where('mt_account_id', $mtAccount->id)
            ->whereHas('orderType', function ($o) {
                $o->where('key', 'update_account_leverage');
            })
            ->where('created_at', '>', now()->subDays(30)->endOfDay())
            ->status('1')
            ->count();

        if ($today_orders >= 1 || $orders_within_30_day >= 5) {
            return false;
        }

        return true;
    }
}
