<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GeneralController extends Controller
{
    public function ip(Request $request)
    {
        $data = [
            'SERVER_ADDR',
            'SERVER_PORT',
            'REMOTE_ADDR',
            'REMOTE_PORT',
            'SERVER_SOFTWARE',
            'HTTP_X_FORWARDED_FOR',
        ];

        return view('templates.crm.admin.general.ip', compact('request', 'data'));
    }

    public function endSession(Request $request)
    {
        $request->session()->flush();

        return redirect()->route('home');
    }
}
