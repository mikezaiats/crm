<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\BulkRemoveReferralJob;
use App\Models\Application;
use App\Models\AppType;
use Illuminate\Http\Request;

class MigrationRemoveReferralController extends Controller
{
    public function index()
    {
        return view('templates.crm.admin.migration.bulk_referral_remove');
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'app_ids' => 'required',
            'comment' => 'required|string|max:199',
        ]);

        // remove INGOT- and spaces
        $app_ids = str_replace([
            'INGOT-',' '
        ], '', $request->app_ids);
        $app_ids = array_unique(explode(',', $app_ids));

        $comment = $request->comment;

        // get only my apps
        $app_ids = Application::query()
            ->userApplications()
            ->whereIntegerInRaw('id', $app_ids)
            ->whereHas('appType', function ($t) {
                $t->whereIn('name', AppType::$partnerAppTypes);
            })
            ->pluck('id')
            ->toArray();

        if (!count($app_ids)) {
            $request->session()->flash('info', trans('content.no_data_available'));

            return redirect()->back();
        }

        dispatch(new BulkRemoveReferralJob($app_ids, $comment, auth()->user()));

        $request->session()->flash('success', trans('content.process_started'));

        return redirect()->back();
    }
}
