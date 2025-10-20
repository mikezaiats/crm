<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

class ChangePasswordController extends Controller
{
    public function changePasswordForm()
    {
        return view('templates.site.auth.change-password');
    }
}
