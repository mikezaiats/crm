<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AppOpportunityOption;
use Illuminate\Http\Request;

class AppOpportunityOptionController extends Controller
{
    public function index()
    {
        abort(404);
    }

    public function create()
    {
        abort(404);
    }

    public function store(Request $request)
    {
        $application_id = $request->get('application_id');

        abort_if(!Application::isMyApplication($application_id), 403);

        $app_opportunity_options = $this->validate(request(), [
            'opportunity_option_id' => 'required:exists:opportunity_options,id,deleted_at,NULL',
            'application_id' => 'required|exists:applications,id,deleted_at,NULL',
        ]);

        AppOpportunityOption::updateOrCreate([
            'application_id' => $app_opportunity_options['application_id'],
        ], [
            'opportunity_option_id' => $app_opportunity_options['opportunity_option_id'],
        ]);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function show($id)
    {
        abort(404);
    }

    public function edit($id)
    {
        abort(404);
    }

    public function update(Request $request, $id)
    {
        abort(404);
    }

    public function destroy($id)
    {
        abort(404);
    }
}
