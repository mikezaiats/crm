<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Integrations\IDWise\IDWiseService;
use App\Models\WebhookLog;
use App\Services\DocumentService;
use Illuminate\Http\Request;
use Throwable;

class IDWiseController extends Controller
{
    public function __construct(
        protected IDWiseService   $idwiseService,
        protected DocumentService $documentService
    ) {
    }

    public function store(Request $request, string $entity = 'dev')
    {
        try {
            WebhookLog::query()->create([
                'webhook_name' => 'IDWise',
                'webhook_url' => $request->url(),
                'response' => json_encode($request->all()),
            ]);

            if (!affiliate_config_key('idwise_enabled', 'global')) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'IDWise integration is disabled.',
                ]);
            }

            $event = $request->input('event');
            $referenceNo = $request->input('body.referenceNo');
            $journeyId = $request->input('body.journeyId');

            $journeyResult = $this->idwiseService
                ->setCredentials($entity)
                ->getJourneyResult($journeyId);

            if (blank($journeyResult)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Journey data not found.',
                ]);
            }

            $this->documentService->processIDWiseVerification(
                journeyResult: $journeyResult,
                referenceNo: $referenceNo,
                event: $event
            );

            return response()->json([
                'status' => 'success',
                'message' => 'Webhook processed successfully.',
            ]);
        } catch (Throwable $exception) {
            report_error(['table_name' => 'webhook_logs', 'error' => 'IDWise webhook processing failed'], $exception);

            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage(),
            ]);
        }
    }
}
