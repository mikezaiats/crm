<?php

namespace App\Jobs;

use Throwable;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\TemporaryUserDocument;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Intervention\Image\Facades\Image;

class IdwiseUploadTemporaryUserDocumentJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    private $user;

    /**
     * Create a new job instance.
     */
    public function __construct($user)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $config = config('idwise');

        $entityCode = match ($this->user->application->affiliateWebsite->iso) {
            'au' => 'asic',
            default => $this->user->application->affiliateWebsite->iso,
        };

        $userDocuments = TemporaryUserDocument::query()
            ->where('user_id', $this->user->id)
            ->with(['user', 'documentType:id,key'])
            ->get();

        $username = $config[$entityCode . '_username'] ?? null;
        $password = $config[$entityCode . '_password'] ?? null;

        // _id_only_journey_id for ID only max front and back (2 documents)
        // if more than 2 documents, use _id_utility_journey_id for ID + Utility bill + others
        $flowId = $config[$entityCode . '_id_only_journey_id'] ?? null;
        if ($userDocuments->count() > 2) {
            $flowId = $config[$entityCode . '_id_utility_journey_id'] ?? null;
        }

        $baseUrl = $config['base_url'];

        if (!$username || !$password || !$flowId || !$baseUrl) {
            $this->fail("Missing IDWise configuration for entity code: $entityCode");

            Log::channel('idwise_api')->error("Missing IDWise configuration for entity code: $entityCode");

            return;
        }

        Log::channel('idwise_api')->info("Starting document upload for user {$this->user->application_id} with " . $userDocuments->count() . ' documents.');

        if ($userDocuments->isEmpty()) {
            Log::channel('idwise_api')->warning("No user documents found for user {$this->user->application_id}");

            return;
        }

        $journeyStartResponse = Http::asJson()
            ->acceptJson()
            ->withBasicAuth($username, $password)
            ->when(is_local_env(), function ($http) {
                return $http->withoutVerifying();
            })
            ->post("$baseUrl/v2/start-journey", [
                'flow_id' => $flowId,
                'reference_no' => (string) $this->user->application_id,
            ]);

        if ($journeyStartResponse->failed()) {
            $this->fail($journeyStartResponse->body());

            return;
        }

        $journeyId = $journeyStartResponse->json('journey_summary.journey_id');

        Log::channel('idwise_api')->info("Started journey {$journeyId} for user {$this->user->application_id}");

        if (!$journeyId) {
            Log::channel('idwise_api')->error("Failed to start journey for user {$this->user->application_id}: " . $journeyStartResponse->body());

            $this->fail("Failed to start journey for user {$this->user->id}: " . $journeyStartResponse->body());
        }

        // Group documents by step
        $documentsByStep = $userDocuments->groupBy(function ($doc) {
            static $othersCount = 0;

            return match ($doc->documentType->key) {
                'id_card_1', 'id_card_2' => '10',
                'utility_bill' => '20',
                default => ++$othersCount === 1 ? '30' : '40',
            };
        });

        foreach ($documentsByStep as $stepId => $docs) {
            try {
                $request = Http::acceptJson()
                    ->withBasicAuth($username, $password)
                        ->when(is_local_env(), function ($http) {
                            return $http->withoutVerifying();
                        })
                    ->attach('journey_id', $journeyId)
                    ->attach('step_id', $stepId);

                $docsToDelete = [];
                $pathsToDelete = [];

                foreach ($docs as $doc) {
                    $imgPath = 'storage/temp-user-documents/' . $doc->path;

                    if (!Storage::exists($imgPath)) {
                        continue;
                    }

                    $imageData = Storage::get($imgPath);
                    $mime = Storage::mimeType($imgPath);
                    $filename = pathinfo($imgPath, PATHINFO_BASENAME);

                    if (!in_array($mime, ['image/png', 'image/jpeg'])) {
                        continue;
                    }

                    // Check image size and resize if necessary (IDWise max: 4MB)
                    $result = $this->resizeImageIfNeeded($imageData, $mime, $filename);

                    // Use different field names for id_card documents
                    $fieldName = match ($doc->documentType->key) {
                        'id_card_2' => 'image2',
                        default => 'image',
                    };

                    $request->attach($fieldName, $result['data'], $result['filename'], [
                        'Content-Type' => $result['mime'],
                    ]);

                    $docsToDelete[] = $doc;
                    $pathsToDelete[] = $imgPath;

                    sleep(3); // Pause to avoid overwhelming the API
                }

                if (empty($docsToDelete)) {
                    continue;
                }

                $response = $request->post("$baseUrl/v2/process-journey-step");

                if ($response->failed()) {
                    Log::channel('idwise_api')->error("Failed to process journey step for application {$this->user->application_id}: " . $response->body());

                    continue;
                }

                // Delete documents and files only after successful upload
                foreach ($docsToDelete as $doc) {
                    $doc->delete();
                }

                Storage::delete($pathsToDelete);
            } catch (Throwable $e) {
                $this->fail($e->getMessage());

                Log::channel('idwise_api')->error("Exception during document upload for user {$this->user->application_id}: " . $e->getMessage());
            }
        }

        // Step 3: Complete Journey
        $journeyCompleteResponse = Http::asJson()
            ->acceptJson()
            ->withBasicAuth($username, $password)
            ->when(is_local_env(), function ($http) {
                return $http->withoutVerifying();
            })
            ->post("$baseUrl/v2/complete-journey", [
                'journey_id' => $journeyId,
            ]);

        if ($journeyCompleteResponse->failed()) {
            Log::channel('idwise_api')->error("Failed to complete journey for application {$this->user->application_id}: " . $journeyCompleteResponse->body());

            return;
        }

        Log::channel('idwise_api')->info("Journey complete response for user {$this->user->application_id}: " . $journeyCompleteResponse->body());
    }

    private function resizeImageIfNeeded(string $imageData, string $mime, string $filename): array
    {
        // Use 4MB as limit to account for multipart form encoding overhead
        $maxSizeBytes = 4 * 1024 * 1024; // 4 MB in bytes
        $currentSize = strlen($imageData);

        // If image is within the limit, return as-is
        if ($currentSize <= $maxSizeBytes) {
            return [
                'data' => $imageData,
                'mime' => $mime,
                'filename' => $filename,
            ];
        }

        Log::channel('idwise_api')->info("Image size ({$currentSize} bytes) exceeds 4MB limit. Resizing for user {$this->user->application_id}");

        try {
            $image = Image::make($imageData);

            // Get original dimensions
            $originalWidth = $image->width();
            $originalHeight = $image->height();

            // Calculate the reduction ratio needed based on file size
            $reductionRatio = sqrt($maxSizeBytes / $currentSize);

            // Calculate target dimensions
            $targetWidth = (int) ($originalWidth * $reductionRatio);
            $targetHeight = (int) ($originalHeight * $reductionRatio);

            // Ensure minimum dimensions (1,280x720 per IDWise requirements)
            $minWidth = 1280;
            $minHeight = 720;

            if ($targetWidth < $minWidth || $targetHeight < $minHeight) {
                // Calculate which dimension is the limiting factor
                $widthRatio = $minWidth / $targetWidth;
                $heightRatio = $minHeight / $targetHeight;
                $limitingRatio = max($widthRatio, $heightRatio);

                $targetWidth = (int) ($targetWidth * $limitingRatio);
                $targetHeight = (int) ($targetHeight * $limitingRatio);
            }

            // Resize image
            $image->resize($targetWidth, $targetHeight, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            // Try different quality levels to get under the size limit
            $qualities = [75, 70, 65, 60];
            $resizedData = null;

            foreach ($qualities as $quality) {
                // Always encode as JPEG for better compression
                $testData = (string) $image->encode('jpg', $quality);
                $testSize = strlen($testData);

                if ($testSize <= $maxSizeBytes) {
                    $resizedData = $testData;

                    break;
                }
            }

            // If still too large, reduce dimensions further
            if ($resizedData === null) {
                $targetWidth = (int) ($targetWidth * 0.8);
                $targetHeight = (int) ($targetHeight * 0.8);

                $image = Image::make($imageData);
                $image->resize($targetWidth, $targetHeight, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });

                $resizedData = (string) $image->encode('jpg', 70);
            }

            // Update filename extension to .jpg since we always convert to JPEG
            if (!str_ends_with(strtolower($filename), '.jpg') && !str_ends_with(strtolower($filename), '.jpeg')) {
                $filename = preg_replace('/\.[^.]+$/', '.jpg', $filename);
            }

            return [
                'data' => $resizedData,
                'mime' => 'image/jpeg',
                'filename' => $filename,
            ];
        } catch (Throwable $e) {
            Log::channel('idwise_api')->error("Failed to resize image for user {$this->user->application_id}: " . $e->getMessage());

            // Return original image data if resizing fails
            return [
                'data' => $imageData,
                'mime' => $mime,
                'filename' => $filename,
            ];
        }
    }
}
