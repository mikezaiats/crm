<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewLicenseConfirmation;
use Illuminate\Http\Request;

class NewLicenseConfirmationController extends Controller
{
    public function index()
    {
        return abort(404);
    }

    public function storeConfirmation(Request $request)
    {
        NewLicenseConfirmation::query()->updateOrCreate([
            'user_id' => $request->user()->id,
        ], [
            'ip_address' => ip_address(),
        ]);

        return response(['success' => true]);
    }
}
