<?php

namespace App\Http\Controllers;

use App\Models\DynamicEmailLog;
use App\Enums\DynamicEmailStatus;
use App\Models\DynamicEmailActivityLog;
use Illuminate\Http\Request;
use Exception;

class DynamicEmailTrackerController extends Controller
{
    public function trackOpen(Request $request, $token)
    {
        $emailLog = DynamicEmailLog::query()->where('track_token', $token)?->first();
        if ($emailLog) {
            try {
                DynamicEmailActivityLog::create([
                    'email_log_id' => $emailLog->id, // Use the ID from the created email log
                    'status' => DynamicEmailStatus::Opened->value, // Example status using enum
                ]);
            } catch (Exception $e) {
                report_error(['table_name' => 'dynamic_email_activity_log'], $e);
            }
        }

        //dumy pixel to keep the image hidden in the email
        $gifData = base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');

        return response($gifData, 200)->header('Content-Type', 'image/gif');
    }
}
