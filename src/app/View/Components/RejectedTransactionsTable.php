<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Closure;

class RejectedTransactionsTable extends Component
{
    public $applicationId;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($applicationId)
    {
        $this->applicationId = $applicationId;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|Closure|string
     */
    public function render()
    {
        return view('components.rejected-transactions-table');
    }
}
