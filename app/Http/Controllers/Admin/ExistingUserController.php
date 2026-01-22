<?php

namespace App\Http\Controllers\Admin;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ExistingUserController extends Controller
{
    public function index(Request $request)
    {
        $user = null;

        if ($request->has('email')) {
            $user = User::query()
                ->whereHas('role', function ($query) {
                    $query->whereIn('name', Role::$client_roles);
                })
                ->where('email', 'like', '%' . $request->get('email') . '%')
                ->with([
                    'country:id,name',
                ])
                ->first();
        }

        return view('templates.crm.admin.existing_users.index', compact('request', 'user'));
    }
}
