<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Session;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $users_sessions = Session::query();

        $visitors = Session::VISITOR_TYPES;

        $ip_address_selected = $request->get('ip_address');
        if (!empty($ip_address_selected)) {
            $users_sessions->where('ip_address', $ip_address_selected);
        }

        $name_selected = $request->get('name');
        if (!empty($name_selected)) {
            $users_sessions->whereHas('user', function ($u) use ($name_selected) {
                $user_name = explode(' ', $name_selected);
                $first_name = $user_name[0];
                if (count($user_name) > 1) {
                    $last_name = $user_name[count($user_name) - 1];
                }

                $u->where('first_name', 'like', '%'.$first_name.'%');
                if (!empty($last_name)) {
                    $u->where('last_name', 'like', '%'.$last_name.'%');
                }
            });
        }

        $visitor_type_selected = $request->get('visitor_type');
        if (!empty($visitor_type_selected)) {
            if ($visitor_type_selected == 'client') {
                $users_sessions->whereNull('user_id');
            } else {
                $users_sessions->whereNotNull('user_id');
            }
        }

        $users_sessions = $users_sessions->latest('last_activity')->paginate();

        return view('templates.crm.admin.user_session.index', compact('users_sessions', 'request', 'visitors'));
    }

    public function destroy(Request $request, $id)
    {
        $users_sessions = Session::query()->where('id', $id);
        if (!$users_sessions) {
            abort(404);
        }

        $users_sessions->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
