<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Libraries\ServicesApi\Sumsub\Sumsub;
use App\Models\User;
use App\Models\UserDocumentReview;
use App\Models\WebhookLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/*
'applicantId' => '5e27f0600a975a05d204554d',
'inspectionId' => '5e27f0600a975a05d204554e',
'correlationId' => 'req-e5c331c7-eccd-483a-b678-4d513b88cc8c',
'externalUserId' => 'INGOT-3495',
'type' => 'applicantReviewed',
'reviewResult' =>
array (
'moderationComment' => NULL,
'clientComment' => NULL,
'reviewAnswer' => 'GREEN',
),
'reviewStatus' => 'completed',
)

-- reviewStatus
1- init: Initial registration has started. A client is still in the process of filling out the applicant profile. Not all required documents are currently uploaded.
2- pending: An applicant is ready to be processed.
3- queued: The checks have been started for the applicant.
4- completed: The check has been completed

-- reviewAnswer
Provide GREEN or RED to simulate answer you need

-- rejectLabels
Reasons for rejections

-- reviewRejectType
Choose EXTERNAL, FINAL or RETRY to simulate other types of rejections
 */
class SumsubController extends Controller
{
    private Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;

        $this->addToWebhookLogs();
    }

    /**
     * @return void
     */
    public function addToWebhookLogs(): void
    {
        try {
            WebhookLog::query()->create([
                'webhook_name' => 'Sumsub',
                'webhook_url' => $this->request->url(),
                'response' => json_encode($this->request->all()),
            ]);
        } catch (Throwable $e) {
            Log::error($e->getMessage());
            report_error(['table_name' => 'webhook_logs', 'error' => 'Sumsub webhook log creation failed'], $e);
        }
    }

    public function applicantReviewed()
    {
        $request = app('request');

        $externalUserId = $request->get('externalUserId');
        $reviewResult = $request->get('reviewResult');
        $reviewStatus = $request->get('reviewStatus');
        $applicantId = $request->get('applicantId');

        if ($externalUserId && $reviewStatus) {
            if ($reviewStatus == 'completed' && count((array) $reviewResult) > 0) {
                $sumsubService = new Sumsub();
                if (Str::contains($externalUserId, $sumsubService->prefex)) {
                    $userId = $sumsubService->getUserId($externalUserId);
                    if ($userId) {
                        $userObj = User::find($userId);
                        if ($userObj) {
                            $sumsubService->getApplicantDocuments($applicantId);

                            // store the review status
                            UserDocumentReview::query()->create([
                                'user_id' => $userId,
                                'review' => $reviewResult,
                            ]);
                        }
                    }
                }
            }
        }
    }
}
