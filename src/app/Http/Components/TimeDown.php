<?php

namespace App\Http\Components;

use App\Models\Order;
use Carbon\Carbon;
use Livewire\Component;

class TimeDown extends Component
{
    public $user;

    public $order_time;

    public $getExecutionTime;

    public $mins;

    public $sec;

    public $end_interval;

    public $separator;

    public function mount()
    {
        $this->end_interval = 1;
        $this->user = auth()->user();
    }

    public function intervalTime()
    {
        $user_order = Order::query()->where('user_id', $this->user->id)->whereHas('OrderType', function ($o) {
            $o->where('key', 'application_verification');
        })->whereHas('application', function ($a) {
            $a->whereHas('user.userExtra', function ($u) {
                $u->where('trading_on_behalf', '0');
            })->whereHas('appType', function ($type) {
                $type->where('name', '!=', 'corporate');
            });
        })->status('0')->first();

        if ($user_order) {
            $end_time = $user_order->created_at->addMinutes(40);
            $this->mins = Carbon::parse(now())->diff($end_time)->format('%i');
            $this->separator = ':';
            $this->sec = Carbon::parse(now())->diff($end_time)->format('%s');

            if (now() > $end_time) {
                $this->end_interval = 0;
            }
        }
    }

    public function render()
    {
        return view('components.time-down');
    }
}
