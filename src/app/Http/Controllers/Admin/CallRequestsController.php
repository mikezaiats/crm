<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ThirdPartyApis\MicrosoftGraph\Calendar\CalenderRequest;
use App\Http\Controllers\Controller;
use App\Mail\NotifyUserCallRequestStatus;
use App\Models\ContactReminder;
use Carbon\Carbon;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use JsonException;

class CallRequestsController extends Controller
{
    /**
     * Redirect the user to the call request page to choose a date and time.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|mixed|string
     */
    public function index(): mixed
    {
        $user = auth()->user();

        $scheduled_calls = ContactReminder::query()->whereHas('adminApplication', function ($a) {
            $a->userApplications();
        })->orWhereHas('recipientApplication', function ($r) {
            $r->userApplications();
        })->with([
            'adminApplication.user',
            'scheduledApplicationsCallRequest.user.country',
            'scheduledApplicationsCallRequest.user.application.appType',
            'scheduledApplicationsCallRequest.user.application.company.country',
        ])->latest('id')->paginate();

        return view('templates.crm.admin.call_request.index', compact('user', 'scheduled_calls'));
    }

    /**
     * Update the call request for the given user.
     *
     * @param $id
     * @param $status
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeCallRequest($id, $status): \Illuminate\Http\RedirectResponse
    {
        $user = auth()->user();

        $scheduled_call = ContactReminder::with('scheduledApplicationsCallRequest')->findOrFail($id);
        $scheduled_call->status = $status;
        $scheduled_call->save();

        $client = $scheduled_call->scheduledApplicationsCallRequest->mainUser;
        $userLocale = $client->language->abbreviation ?? 'en';

        if ($status == '1') {
            $date = [
                'start' => Carbon::create($scheduled_call->contact_time)->format('Y-m-d H:i:s'),
                'end' => Carbon::create($scheduled_call->contact_time)->addMinutes(15)->format('Y-m-d H:i:s'),
            ];

            try {
                $calender_request = new CalenderRequest();
                $calender_request->setCalendarEvent($user->email, $date, $scheduled_call->scheduledApplicationsCallRequest);
            } catch (GuzzleException | JsonException $e) {
                Log::error($e->getMessage());
            }
        }

        Mail::to($client->email)->locale($userLocale)->send(
            new NotifyUserCallRequestStatus($client, $status, $userLocale)
        );

        return back()->with('success', __('content.updated_successfully'));
    }
}
