<?php

namespace App\Integrations\IDWise;

use App\Integrations\IDWise\DTOs\DocumentAttachment;
use App\Integrations\IDWise\DTOs\JourneyResult;
use App\Models\ErrorLog;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class IDWiseService
{
    private ?string $baseUrl;

    private ?string $username;

    private ?string $password;

    public function __construct()
    {
        $baseUrl = affiliate_config_key('idwise_base_url', 'global');
        $this->baseUrl = $baseUrl ? rtrim($baseUrl, '/') : null;
    }

    /**
     * Set API credentials based on the affiliate website iso.
     *
     * @param  string  $iso  The affiliate website iso (e.g., 'global', 'jo', 'au', 'africa', 'cyprus')
     */
    public function setCredentials(string $iso): self
    {
        $iso = match ($iso) {
            'jsc' => 'jo',
            'asic' => 'au',
            default => $iso,
        };

        $this->username = affiliate_config_key('idwise_username', $iso);
        $this->password = affiliate_config_key('idwise_password', $iso);

        return $this;
    }

    /**
     * Process complete document upload journey.
     *
     * @param  string  $flowId  The flow ID for the journey
     * @param  string  $referenceNo  The reference number for the journey
     * @param  array<string, DocumentAttachment[]>  $documentsByStep  Array of documents grouped by step ID
     * @return JourneyResult|null Returns journey result on success, null on failure
     */
    public function uploadDocumentsJourney(string $flowId, string $referenceNo, array $documentsByStep): ?JourneyResult
    {
        try {
            // Step 1: Start Journey
            $startResponse = Http::asJson()
                ->acceptJson()
                ->withBasicAuth($this->username, $this->password)
                ->when(is_local_env(), function ($http) {
                    return $http->withoutVerifying();
                })
                ->post("{$this->baseUrl}/v2/start-journey", [
                    'flow_id' => $flowId,
                    'reference_no' => $referenceNo,
                ]);

            if ($startResponse->failed()) {
                Log::channel('idwise_api')->error("Failed to start journey for reference {$referenceNo}: ".$startResponse->body());

                return null;
            }

            $journeyId = $startResponse->json('journey_summary.journey_id');

            if (!$journeyId) {
                ErrorLog::query()->create([
                    'table_name' => 'Execute IDWise Upload Journey',
                    'error' => "Failed to get journey ID for reference {$referenceNo}",
                    'ip_address' => ip_address(),
                    'request' => "Reference No: {$referenceNo}, Flow ID: {$flowId}",
                ]);
                Log::channel('idwise_api')->error("Failed to get journey ID for reference {$referenceNo}");

                return null;
            }

            Log::channel('idwise_api')->alert("Started journey {$journeyId} for reference {$referenceNo}");

            // Step 2: Process Journey Steps
            foreach ($documentsByStep as $stepId => $attachments) {
                $request = Http::acceptJson()
                    ->withBasicAuth($this->username, $this->password)
                    ->when(is_local_env(), function ($http) {
                        return $http->withoutVerifying();
                    })
                    ->attach('journey_id', $journeyId)
                    ->attach('step_id', $stepId);

                foreach ($attachments as $attachment) {
                    $request->attach(
                        $attachment->fieldName,
                        $attachment->data,
                        $attachment->filename,
                        ['Content-Type' => $attachment->mime]
                    );
                }

                $stepResponse = $request->post("{$this->baseUrl}/v2/process-journey-step");

                if ($stepResponse->failed()) {
                    ErrorLog::query()->create([
                        'table_name' => 'Execute IDWise Upload Journey',
                        'error' => "Failed to process journey step {$stepId} for journey {$journeyId}: ".$stepResponse->body(),
                        'ip_address' => ip_address(),
                        'request' => "Reference No: {$referenceNo}, Flow ID: {$flowId}",
                    ]);
                    Log::channel('idwise_api')->error("Failed to process journey step {$stepId} for journey {$journeyId}: ".$stepResponse->body());
                    continue;
                }
            }

            // Step 3: Complete Journey
            $completeResponse = Http::asJson()
                ->acceptJson()
                ->withBasicAuth($this->username, $this->password)
                ->when(is_local_env(), function ($http) {
                    return $http->withoutVerifying();
                })
                ->post("{$this->baseUrl}/v2/complete-journey", [
                    'journey_id' => $journeyId,
                ]);

            if ($completeResponse->failed()) {
                ErrorLog::query()->create([
                    'table_name' => 'Execute IDWise Upload Journey',
                    'error' => "Failed to complete journey {$journeyId}: ".$completeResponse->body(),
                    'ip_address' => ip_address(),
                    'request' => "Reference No: {$referenceNo}, Flow ID: {$flowId}",
                ]);

                Log::channel('idwise_api')->error("Failed to complete journey {$journeyId}: ".$completeResponse->body());

                return null;
            }

            Log::channel('idwise_api')->info("Journey {$journeyId} completed successfully");

            return new JourneyResult(
                journeyId: $journeyId,
                journeySummary: $startResponse->json('journey_summary')
            );

        } catch (Exception $e) {
            ErrorLog::query()->create([
                'table_name' => 'Execute IDWise Upload Journey',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => "Reference No: {$referenceNo}, Flow ID: {$flowId}",
            ]);

            Log::channel('idwise_api')->error('Exception while processing upload journey: '.$e->getMessage());

            return null;
        }
    }

    /**
     * Get journey result data.
     *
     * @param  string  $journeyId  The journey ID to retrieve
     * @return JourneyResult|null Returns journey data on success, null on failure
     */
    public function getJourneyResult(string $journeyId): ?JourneyResult
    {
        try {
            $response = Http::acceptJson()
                ->withBasicAuth($this->username, $this->password)
                ->when(is_local_env(), function ($http) {
                    return $http->withoutVerifying();
                })
                ->get("{$this->baseUrl}/v2/get/{$journeyId}");

            if ($response->failed()) {
                Log::channel('idwise')->error("Failed to get journey result for {$journeyId}: ".$response->body());

                return null;
            }

            return JourneyResult::from($response->json());
        } catch (Exception $e) {
            Log::channel('idwise')->error("Failed to get journey result for {$journeyId}: ".$e->getMessage());

            return null;
        }
    }

    /**
     * Download an image from IDWise.
     *
     * @param  string  $imagePath  The image path/ID from IDWise
     * @return string|null Returns image content on success, null on failure
     */
    public function downloadImage(string $imagePath): ?string
    {
        try {
            $response = Http::withBasicAuth($this->username, $this->password)
                ->when(is_local_env(), function ($http) {
                    return $http->withoutVerifying();
                })
                ->get("{$this->baseUrl}/image/{$imagePath}");

            if ($response->failed()) {
                Log::channel('idwise')->error("Failed to download image {$imagePath}: ".$response->body());

                return null;
            }

            return $response->body();
        } catch (Exception $e) {
            Log::channel('idwise')->error("Failed to download image {$imagePath}: ".$e->getMessage());

            return null;
        }
    }
}
