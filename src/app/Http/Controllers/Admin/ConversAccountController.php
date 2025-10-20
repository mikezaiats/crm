<?php

namespace App\Http\Controllers\Admin;

use App\Models\Role;
use App\Models\Application;
use Illuminate\Http\Request;
use App\Models\ConversAccount;
use App\Rules\UnsignedInteger;
use App\Http\Controllers\Controller;

class ConversAccountController extends Controller
{
    public function index()
    {
        $conversAccounts = ConversAccount::query()->with('application.mainUser')->paginate();

        return view('templates.crm.admin.convers_account.index', compact('conversAccounts'));
    }

    public function create()
    {
        $applications = Application::query()->whereHas('user', function ($u) {
            $u->whereHas('role', function ($q) {
                $q->whereIn('name', Role::$account_manager_roles);
            });
        })->active()->with('mainUser')->get();

        return view('templates.crm.admin.convers_account.create', compact('applications'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'application_id' => [
                'required',
                'unique:convers_accounts,application_id,NULL,id,deleted_at,NULL'
            ],
            'phone_number' => [
                'required',
                new UnsignedInteger(),
            ]
        ]);

        ConversAccount::query()->create($validatedData);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('convers-accounts.index');
    }

    public function edit($id)
    {
        $conversAccount = ConversAccount::query()->findOrFail($id);

        $applications = Application::query()->whereHas('user', function ($u) {
            $u->whereHas('role', function ($q) {
                $q->whereIn('name', Role::$account_manager_roles);
            });
        })->active()->with('mainUser')->get();

        return view('templates.crm.admin.convers_account.edit', compact(
            'conversAccount',
            'applications'
        ));
    }

    public function update(Request $request, $id)
    {
        $conversAccount = ConversAccount::query()->findOrFail($id);

        $validatedData = $request->validate([
            'application_id' => [
                'required',
                'unique:convers_accounts,application_id,' . $id . ',id,deleted_at,NULL',
            ],
            'phone_number' => [
                'required',
                new UnsignedInteger(),
            ],
        ]);

        $conversAccount->application_id = $validatedData['application_id'];
        $conversAccount->phone_number = $validatedData['phone_number'];
        $conversAccount->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('convers-accounts.index');
    }

    public function destroy(Request $request, $id)
    {
        $conversAccount = ConversAccount::query()->findOrFail($id);
        $conversAccount->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
