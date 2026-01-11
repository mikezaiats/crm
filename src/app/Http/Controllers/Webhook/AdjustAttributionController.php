<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Models\ApplicationUtmData;
use App\Models\UserMobileDevice;
use App\Models\WebhookLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdjustAttributionController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        WebhookLog::query()->create([
            'webhook_name' => 'adjust',
            'webhook_url' => $request->url(),
            'response' => json_encode($request->all()),
        ]);

        $source = $request->input('source');
        $campaign = $request->input('campaign');
        $adgroup = $request->get('adgroup');
        $creative = $request->get('creative');
        $deviceToken = $request->get('adid');
        $deviceType = $request->get('os_name');

        $mobileDevice = UserMobileDevice::query()
            ->where('device_token', $deviceToken)
            ->where('device_type', $deviceType)
            ->with([
                'user:id,application_id',
            ])
            ->latest()
            ->first();

        if (!$mobileDevice) {
            return response()->json(
                ['message' => 'Advertising id not found'],
                JsonResponse::HTTP_BAD_REQUEST
            );
        }

        if (collect(['campaign', 'adgroup', 'creative'])->every(fn ($item) => empty($request->get($item)))) {
            return response()->json(
                ['message' => 'Attribution data is missing'],
                JsonResponse::HTTP_BAD_REQUEST
            );
        }

        ApplicationUtmData::query()->updateOrCreate([
            'application_id' => $mobileDevice->user->application_id,
        ], [
            'utm_data' => [
                'utm_source' => $source,
                'utm_campaign' => $campaign,
                'utm_content' => $adgroup,
                'utm_medium' => $creative,
            ]
        ]);

        return response()->json(
            ['message' => 'Attribution data updated successfully'],
            JsonResponse::HTTP_OK
        );
    }
}
