<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\MigrationMtGroup;
use App\Models\MtGroup;
use Exception;
use Illuminate\Http\Request;

class MigrationMtGroupController extends Controller
{
    public function index()
    {
        $mtGroup = MtGroup::query()
            ->where('account_type', 'real')
            ->withAggregate('tradingServer', 'display_name')
            ->latest('id')
            ->get();

        return view('templates.crm.admin.migration.mt_groups', compact('mtGroup'));
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'from_mt_group_id' => 'required|array',
            'to_mt_group_id' => 'required|exists:mt_groups,id',
            'options' => 'nullable',
        ]);

        try {
            MigrationMtGroup::dispatch($request);

            session()->flash('info', __('content.process_started'));
        } catch (Exception $e) {
            session()->flash('fail', __('content.request_failed'));

            report_error(['table_name' => 'MigrationMtGroupController'], $e);
        }

        return redirect()->back();
    }
}
