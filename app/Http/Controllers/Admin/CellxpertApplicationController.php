<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\CellxpertApplication;
use Illuminate\Http\Request;

class CellxpertApplicationController extends Controller
{
    public function destroy(Request $request, $id)
    {
        $application = Application::findOrFail($id);

        abort_if(!Application::isMyApplication($id), 403);

        $cellxpertApp = CellxpertApplication::query()->where('application_id', $application->id)->first();
        if ($cellxpertApp) {
            $cellxpertApp->delete();
            $request->session()->flash('success', 'content.deleted_successfully');
        } else {
            $request->session()->flash('fail', 'content.something_went_wrong');
        }
    }
}
