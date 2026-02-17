<?php

namespace App\Http\Controllers\Api;

use Throwable;
use JsonException;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Helpers\ThirdPartyApis\MicrosoftGraph\Calendar\CalenderRequest;

class MicrosoftCalendarApiGraphController extends Controller
{
    /**
     * @param  Request  $request
     * @return \Illuminate\Http
     * zleException
     *
     * @throws JsonException
     */
    public function getSchedule(Request $request): \Illuminate\Http\JsonResponse
    {
        $available_times = [];

        try {
            $email = auth()->user()?->getAccountManager()?->email;
            $date = $request->get('date');

            if (!$date) {
                $date = date('Y-m-d');
            }

            if ($request->get('time_zone') != null) {
                $time_zone = $request->get('time_zone');
            } else {
                $time_zone = config('app.timezone');
            }

            $dates = [
                'start' => $date . 'T08:30:00',
                'end' => $date . 'T17:00:00',
            ];

            // Get the available times for account manager
            $calender_request = new CalenderRequest();
            $available_times = $calender_request->getAvailableTimes($email, $dates, $time_zone);
        } catch (Throwable $e) {
            report_error(['table_name' => 'MicrosoftCalendarApiGraphController > getSchedule'], $e);
        }

        return response()->json($available_times);
    }
}
