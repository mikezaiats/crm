<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ClientSummary extends Component
{
    public $applicationId;

    /**
     * Create a new component instance.
     */
    public function __construct($applicationId)
    {
        $this->applicationId = $applicationId ;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.client-summary');
    }
}
