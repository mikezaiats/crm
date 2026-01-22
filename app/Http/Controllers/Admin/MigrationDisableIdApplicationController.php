<?php

namespace App\Http\Controllers\Admin;

use App\Models\AppType;
use App\Models\Application;
use Illuminate\Http\Request;
use App\Jobs\BulkDisableIdAppIdJob;
use App\Http\Controllers\Controller;

class MigrationDisableIdApplicationController extends Controller
{
    public function index()
    {
        return view('templates.crm.admin.migration.bulk_id_disable_app');
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'app_ids' => 'required',
            'comment' => 'required|string|max:191',
        ]);

        // remove INGOT- and spaces
        $app_ids = str_replace([
            'INGOT-',' '
        ], '', $request->app_ids);
        $app_ids = array_unique(explode(',', $app_ids));

        $app_ids = Application::query()
            ->whereHas('appType', function ($query) {
                $query->whereIn('name', AppType::$registrable);
            })
            ->userApplications()
            ->whereIntegerInRaw('id', $app_ids)
            ->pluck('id')
            ->toArray();

        if (!$app_ids) {
            $request->session()->flash('info', trans('content.no_data_available'));

            return redirect()->back();
        }

        $comment = $request->comment;

        dispatch(new BulkDisableIdAppIdJob($app_ids, $comment, auth()->user()));

        $request->session()->flash('success', trans('content.process_started'));

        return redirect()->back();
    }
}
