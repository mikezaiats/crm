<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\NotifyAccountManagerCallRequest;
use App\Models\ContactReminder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Exception;

class RequestCallController extends Controller
{
    /**
     * Redirect the user to the call request page to choose a date and time.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|mixed|string
     */
    public function index(): mixed
    {
        $user = auth()->user();

        return view('templates.crm.members.call-request', compact('user'));
    }

    /**
     * Store the desired date and time picked by user
     * to schedule a call with the account manager.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $time_zone = null;
        $user = auth()->user();
        $last_ip = $user->application->mainUser->latestLogin?->ip_address;
        if ($last_ip) {
            $location = geo_location($last_ip);
            if ($location && isset($location->time_zone)) {
                $time_zone = $location->time_zone->name;
            } else {
                $time_zone = config('app.timezone');
            }
        }
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
        ]);
        $time = $request->get('time');
        $date = $request->get('date');
        $account_manager = $user->getAccountManager();
        $userLocale = $account_manager->language->abbreviation ?? 'en';
        $contact_time = Carbon::create($date . ' ' . $time, tz:$time_zone)->format('Y-m-d H:i:s');

        // Check the timezone of user and set the timezone of the contact time
        if ($time_zone != config('app.timezone')) {
            $contact_time = Carbon::create($date . ' ' . $time, tz:$time_zone)
                ->setTimezone(config('app.timezone'))
                ->format('Y-m-d H:i:s');
        }

        ContactReminder::query()->create([
            'admin_application_id' => $user->application->id ?? null,
            'recipient_application_id' => $account_manager->application->id ?? null,
            'contact_time' => $contact_time,
            'model_id' => $user->application->id,
            'status' => '0',
        ]);

        try {
            Mail::to($account_manager->email)->locale($userLocale)->send(
                new NotifyAccountManagerCallRequest($user, $contact_time, $userLocale)
            );
        } catch (Exception $e) {
            report_error(['table_name' => 'orders'], $e);
        }

        return back()->with('success', __('content.added_successfully'));
    }
}
