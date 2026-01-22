<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\OrderLog;
use App\Models\TemporaryData;
use App\Jobs\UpdateMtAccountInfoJob;

class OrderObserver
{
    public function saved(Order $order)
    {
        if ($order->isDirty()) {
            OrderLog::query()->create([
                'user_id' => $order->user_id,
                'application_id' => $order->application_id,
                'mt_account_id' => $order->mt_account_id,
                'role_id' => $order->role_id,
                'order_type_id' => $order->order_type_id,
                'status' => $order->status,
                'comment' => $order->comment,
                'email_tag_id' => $order->email_tag_id,
                'order_id' => $order->id,
                'extra_data' => $order->extra_data,
                'executed_by' => auth()->user()?->id ?? null,
                'ip_address' => ip_address(),
            ]);
        }
    }

    public function updating(Order $order)
    {
        if ($order->isDirty('status')
            && $order->status == 1
            && $order->orderType->key == 'update_profile_information') {
            $data = TemporaryData::withTrashed()->where('order_id', $order->id)->first();
            if ($data) {
                $new_data = json_decode((string) $data->new, true) ?? null;
                if ($new_data) {
                    // update the metatrader account information with the new data
                    dispatch(new UpdateMtAccountInfoJob($new_data, $order->application));
                }
            }
        }
    }
}
