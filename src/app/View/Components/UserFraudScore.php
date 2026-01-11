<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\User;
use Closure;

class UserFraudScore extends Component
{
    public $applicationId;

    public $showFlags;

    public $user;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($applicationId, $showFlags)
    {
        $this->applicationId = $applicationId;

        $this->showFlags = $showFlags;

        $this->user = User::query()->where('application_id', $this->applicationId)->with([
            'application.disabledApplication',
            'application.lastFlagType'
        ])->first();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|Closure|string
     */
    public function render()
    {
        return view('components.user-fraud-score');
    }
}
