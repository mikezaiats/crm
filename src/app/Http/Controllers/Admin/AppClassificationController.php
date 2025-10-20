<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppClassification;
use Illuminate\Http\Request;

class AppClassificationController extends Controller
{
    public function index()
    {
        abort(404);
    }

    public function store(Request $request)
    {
        $app_classification = $this->validate($request, [
            'application_id' => 'required|exists:applications,id,deleted_at,NULL',
            'classification_option_id' => 'required|exists:classification_options,id,deleted_at,NULL',
        ]);

        AppClassification::updateOrCreate([
            'application_id' => $app_classification['application_id'],
        ], [
            'classification_option_id' => $app_classification['classification_option_id'],
        ]);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }
}
