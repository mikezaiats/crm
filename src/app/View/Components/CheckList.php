<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\CheckList as CheckListModel;
use App\Models\TransactionCheckList;
use Closure;

class CheckList extends Component
{
    public $app;

    public $checkList = [];

    public $transaction_id;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($transaction)
    {
        $application = $transaction->application;

        $this->app = $application;

        $this->transaction_id = $transaction->id;

        $checkListItems = CheckListModel::all();

        $transactionItems = TransactionCheckList::query()
            ->where('transaction_id', $transaction->id)
            ->pluck('check_list_id')
            ->toArray();

        foreach ($checkListItems as $checkListItem) {
            if (in_array($application->affiliateWebsite?->regulation_entity_id, $checkListItem->entities)
                && in_array($application->mainUser->country_id, $checkListItem->countries)
                && $transaction->source) {
                if (!in_array($checkListItem->id, $transactionItems)) {
                    $this->checkList[] = $checkListItem;
                } else {
                    $this->checkList[] = TransactionCheckList::query()
                        ->where('transaction_id', $transaction->id)
                        ->where('check_list_id', $checkListItem->id)
                        ->first();
                }
            }
        }
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|Closure|string
     */
    public function render()
    {
        return view('components.check-list');
    }
}
