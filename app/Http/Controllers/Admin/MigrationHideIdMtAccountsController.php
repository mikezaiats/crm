<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\BulkHideMtAccountIdJob;
use App\Models\MtAccount;
use Illuminate\Http\Request;

class MigrationHideIdMtAccountsController extends Controller
{
    public function index()
    {
        return view('templates.crm.admin.migration.bulk_id_hide_mt');
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'mt_ids' => 'required',
        ]);

        // remove INGOT- and spaces
        $mt_ids = array_unique(explode(',', $request->mt_ids));

        $mt_ids = MtAccount::query()
            ->whereHas('application', function ($a) {
                $a->userApplications();
            })
            ->whereIntegerInRaw('id', $mt_ids)
            ->pluck('id')
            ->toArray();

        if (!$mt_ids) {
            $request->session()->flash('info', trans('content.no_data_available'));

            return redirect()->back();
        }

        dispatch(new BulkHideMtAccountIdJob($mt_ids, auth()->user()));

        $request->session()->flash('success', trans('content.process_started'));

        return redirect()->back();
    }
}
