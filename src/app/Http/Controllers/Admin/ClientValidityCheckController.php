<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppType;
use App\Models\User;
use App\Rules\UnsignedInteger;
use App\Rules\ValidCombinedPhone;
use App\Rules\ValidEmail;
use Illuminate\Http\Request;

class ClientValidityCheckController extends Controller
{
    public function index(Request $request)
    {
        return view('templates.crm.admin.client_validity_checks.index', compact('request'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => [
                'nullable',
                'required_without:phone,post_code',
                'email:rfc,spoof,filter',
                new ValidEmail(),
            ],
            'post_code' => [
                'nullable',
                'required_with:phone',
                'required_without:email',
                'string',
                'regex:/^\+?[0-9]{1,5}$/',
            ],
            'phone' => [
                'nullable',
                'required_with:post_code',
                'required_without:email',
                'string',
                'between:8,11',
                new UnsignedInteger(),
                new ValidCombinedPhone($request->get('post_code')),
            ],
        ]);

        if ($data['email'] && ($data['phone'] || $data['post_code'])) {
            return back()->withErrors([
                'email' => trans('content.cannot_provide_both_email_and_phone'),
                'post_code' => null,
                'phone' => trans('content.cannot_provide_both_email_and_phone'),
            ])->withInput();
        }

        $userPhone = $data['phone'];
        if ($data['phone'] && $data['post_code']) {
            $userPhone = convert_to_e164_with_hyphen($data['phone'], $data['post_code']);
        }

        $user = User::query()
            ->when($data['phone'], fn ($q) => $q->phone($userPhone))
            ->when(
                $data['email'],
                fn ($q) => $q->where('email', $data['email'])
            )
            ->whereHas('application.appType', function ($q) {
                $q->whereIn('name', AppType::$registrable);
            })
            ->with([
                'application.archivedApplication',
                'application.suspendedApplication',
                'application.disabledApplication',
            ])
            ->first();

        if (!$user) {
            $request->session()->flash('failed_msg', trans('content.client_not_found'));

            return back()->withInput();
        }

        // check if the application is archived
        if ($user->application->archivedApplication) {
            $request->session()->flash('failed_msg', trans('content.client_is_archived'));

            return back()->withInput();
        }

        // check if the application is suspended
        if ($user->application->suspendedApplication) {
            $request->session()->flash('failed_msg', trans('content.client_is_suspended'));

            return back()->withInput();
        }

        // check if the application is disabled
        if ($user->application->disabledApplication) {
            $request->session()->flash('failed_msg', trans('content.client_is_disabled'));

            return back()->withInput();
        }

        // registration date check - must be registered for at least 365 days
        $registered_date = $user->created_at->toDateString();
        $date_diff = now()->diffInDays($registered_date);

        if ($date_diff < 365) {
            $request->session()->flash('failed_msg', trans('content.client_trading_with_another_manager'));

            return back()->withInput();
        }

        // last 365 days activity check
        $date = now()->subYear()->toDateString();

        // check if has deposited in the last 365 days
        $has_deposited = $user->application()->lastDepositBeforeDate($date)->exists();
        if ($has_deposited) {
            $request->session()->flash('failed_msg', trans('content.client_trading_with_another_manager'));

            return back()->withInput();
        }

        // check if has withdrawn in the last 365 days
        $has_withdrawn = $user->application()->lastWithdrawnBeforeDate($date)->exists();
        if ($has_withdrawn) {
            $request->session()->flash('failed_msg', trans('content.client_trading_with_another_manager'));

            return back()->withInput();
        }

        // check if has traded in the last 365 days
        $has_traded = $user->application()->lastTradeBefore($date, $user->application_id)->exists();
        if ($has_traded) {
            $request->session()->flash('failed_msg', trans('content.client_trading_with_another_manager'));

            return back()->withInput();
        }

        $request->session()->flash('success_msg', trans('content.client_available_but_inactive'));

        return back()->withInput();
    }
}
