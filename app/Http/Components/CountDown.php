<?php

namespace App\Http\Components;

use Carbon\Carbon;
use Livewire\Component;

class CountDown extends Component
{
    public $expires_at;

    public $mins;

    public $sec;

    public $status;

    public function mount($expires_at)
    {
        $this->status = 1;
        $this->expires_at = $expires_at;
    }

    public function render()
    {
        $this->mins = Carbon::parse(now())->diff($this->expires_at)->format('%i');
        $this->sec = Carbon::parse(now())->diff($this->expires_at)->format('%s');

        if (now() == $this->expires_at) {
            $this->status = 0;
        }

        return view('components.count-down');
    }
}
