<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserRestriction;
use Illuminate\Http\Request;

class UserRestrictionController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $users = UserRestriction::query();

        if ($request->has('application_id')) {
            $users->applicationId($request->application_id);
        }

        if ($request->has('email')) {
            $users->email($request->email);
        }

        if ($request->has('name')) {
            $users->name($request->name);
        }

        $users = $users->with([
            'user:id,first_name,last_name,email,application_id',
        ])->paginate();

        return view('templates.crm.admin.user-restrictions.index', compact('users', 'request'));
    }

    public function create(Request $request)
    {
        return view('templates.crm.admin.user-restrictions.create', compact('request'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email,deleted_at,NULL'],
            'login' => ['nullable', 'boolean'],
            'reset_password' => ['nullable', 'boolean'],
            'ip_addresses' => ['nullable', 'string'],
        ]);

        $user = User::query()->where('email', $request->email)->first();

        # prepare action bitmask
        $action_bitmask = 0;
        if ($request->login) {
            $action_bitmask |= UserRestriction::ACTION_LOGIN;
        }

        if ($request->reset_password) {
            $action_bitmask |= UserRestriction::ACTION_RESET_PASSWORD;
        }

        $ip_addresses = null;
        if ($request->has('ip_addresses')) {
            $ip_addresses = explode(',', str_replace(' ', '', $request->ip_addresses)) ?? [];
        }

        UserRestriction::query()->create([
            'user_id' => $user->id,
            'actions_bitmask' => $action_bitmask,
            'ip_addresses' => $ip_addresses,
        ]);

        return redirect()->route('user-restrictions.index')->with('success', __('content.created_successfully'));
    }

    public function show($id)
    {
        return $this->edit($id);
    }

    public function edit($id)
    {
        $user = UserRestriction::query()->with([
            'user:id,first_name,last_name,email,application_id',
        ])->findOrFail($id);

        return view('templates.crm.admin.user-restrictions.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        # validate request
        $request->validate([
            'login' => ['nullable', 'boolean'],
            'reset_password' => ['nullable', 'boolean'],
            'ip_addresses' => ['nullable', 'string'],
        ]);

        $userRestriction = UserRestriction::query()->findOrFail($id);

        # prepare action bitmask
        $action_bitmask = 0;
        if ($request->login) {
            $action_bitmask |= UserRestriction::ACTION_LOGIN;
        }

        if ($request->reset_password) {
            $action_bitmask |= UserRestriction::ACTION_RESET_PASSWORD;
        }

        $ip_addresses = null;
        if ($request->has('ip_addresses')) {
            $ip_addresses = explode(',', str_replace(' ', '', $request->ip_addresses)) ?? [];
        }

        $userRestriction->actions_bitmask = $action_bitmask;
        $userRestriction->ip_addresses = $ip_addresses;
        $userRestriction->save();

        return redirect()->route('user-restrictions.index')->with('success', __('content.updated_successfully'));
    }

    public function destroy($id)
    {
        $userRestriction = UserRestriction::query()->findOrFail($id);

        $userRestriction->delete();

        return session()->flash('deleted', trans('content.deleted_successfully'));
    }
}
