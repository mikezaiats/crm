<?php

namespace App\Jobs;

use App\Integrations\IDWise\DTOs\DocumentAttachment;
use App\Integrations\IDWise\DTOs\JourneyResult;
use App\Integrations\IDWise\IDWiseReferenceNumberBuilder;
use App\Integrations\IDWise\IDWiseService;
use App\Models\AppType;
use App\Models\Company;
use App\Models\CompanyAuthorizedIndividual;
use App\Models\CompanyAuthorizedSignatory;
use App\Models\CompanyHoldersOwners;
use App\Models\CompanyManager;
use App\Models\TemporaryUserDocument;
use App\Models\User;
use App\Services\MediaService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class IdwiseUploadTemporaryUserDocumentJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    private const SUPPORTED_MIME_TYPES = ['image/png', 'image/jpeg'];

    private const DOCUMENT_STORAGE_PATH = 'storage/temp-user-documents/';

    private const BACK_IMAGE_FIELD_TYPES = [
        'id_card_2',
        'back_of_the_proof_of_identification_holders',
        'back_of_the_proof_of_identification',
    ];

    private const IDWISE_MAX_IMAGE_SIZE_BYTES = 4 * 1024 * 1024;

    private const IDWISE_MIN_IMAGE_WIDTH = 1280;

    private const IDWISE_MIN_IMAGE_HEIGHT = 720;

    private const IDWISE_COMPRESSION_QUALITIES = [75, 70, 65, 60];

    private const API_THROTTLE_DELAY_SECONDS = 3;

    public function __construct(
        private User $user,
    ) {
        $this->onQueue(config('queue.queues_names.web.third_party'));
    }

    public function handle(): void
    {
        if ($this->isCorporateApplication()) {
            $this->handleCorporateDocuments();
        } else {
            $this->handleIndividualDocuments();
        }
    }

    private function handleCorporateDocuments(): void
    {
        $company = $this->user->application->company;
        $modelsToProcess = $this->getCorporateModelsToProcess($company);
        foreach ($modelsToProcess as $modelData) {
            foreach ($modelData['ids'] as $modelId) {
                $this->processModelDocuments($modelData['model'], $modelId);
            }
        }
    }

    private function handleIndividualDocuments(): void
    {
        $this->processModelDocuments(User::class, $this->user->id);
    }

    private function processModelDocuments(string $modelClass, int $modelId): void
    {
        $documents = $this->fetchTemporaryDocuments($modelClass, $modelId);

        if ($documents->isEmpty()) {
            return;
        }

        $this->uploadDocumentsToIdwise($documents, $modelClass, $modelId);
    }

    private function uploadDocumentsToIdwise(Collection $documents, string $modelClass, int $modelId): void
    {
        $iso = $this->getIso();
        $flowId = $this->determineFlowId($documents, $iso);
        if (!$flowId) {
            $this->fail("Missing IDWise flow ID configuration for iso: {$iso}");

            return;
        }

        $referenceNumber = IDWiseReferenceNumberBuilder::build($modelClass, $modelId);
        $documentsByStep = $this->groupDocumentsByStep($documents);
        $preparedData = $this->prepareDocumentsForUpload($documentsByStep);

        if (empty($preparedData['documents'])) {
            return;
        }

        $result = $this->executeJourneyUpload($referenceNumber, $preparedData['documents'], $flowId);

        if (!$result) {
            $this->fail("Failed to complete journey for {$modelClass} {$referenceNumber}");

            return;
        }

        //        $this->cleanupUploadedDocuments($preparedData['toDelete']);
    }

    private function prepareDocumentsForUpload(Collection $documentsByStep): array
    {
        $preparedDocuments = [];
        $documentsToDelete = [];
        $pathsToDelete = [];

        foreach ($documentsByStep as $stepId => $docs) {
            foreach ($docs as $doc) {
                $processedDocument = $this->processDocument($doc);
                if (!$processedDocument) {
                    continue;
                }

                $preparedDocuments[$stepId][] = $processedDocument;
                $documentsToDelete[] = $doc;
                $pathsToDelete[] = $processedDocument->path;

                sleep(self::API_THROTTLE_DELAY_SECONDS);
            }
        }

        return [
            'documents' => $preparedDocuments,
            'toDelete' => [
                'models' => $documentsToDelete,
                'paths' => $pathsToDelete,
            ],
        ];
    }

    private function processDocument(TemporaryUserDocument $document): ?DocumentAttachment
    {
//        if ($document->documentType === null) {
//            return null;
//        }
//
//        $imagePath = $this->buildDocumentPath($document->path);
//
//        if (!Storage::exists($imagePath)) {
//            return null;
//        }
//
//        $imageData = Storage::get($imagePath);
//        $mimeType = Storage::mimeType($imagePath);
//
//        if (!$this->isSupportedMimeType($mimeType)) {
//            return null;
//        }
//
//        $filename = pathinfo($imagePath, PATHINFO_BASENAME);
//        $processedImage = $this->resizeDocumentImage($imageData, $mimeType, $filename);
//        $fieldName = $this->determineFieldName($document->documentType->key);
//
//        return DocumentAttachment::create(
//            fieldName: $fieldName,
//            data: $processedImage['data'],
//            filename: $processedImage['filename'],
//            mime: $processedImage['mime'],
//            path: $imagePath
//        );

        if ($document->documentType === null) {
            return null;
        }

        $imagePath = $this->buildDocumentPath($document->path);

        // Generate internal media route URL
        $url = route('media-resources.show', ['f' => $imagePath]);

        try {
            $response = Http::withHeaders([
                'Accept' => '*/*',
            ])->get($url);

            if (!$response->successful()) {
                return null;
            }

            $imageData = $response->body();
            $mimeType = $response->header('Content-Type');

            if (!$this->isSupportedMimeType($mimeType)) {
                return null;
            }

            $filename = pathinfo($imagePath, PATHINFO_BASENAME);
            $processedImage = $this->resizeDocumentImage($imageData, $mimeType, $filename);
            $fieldName = $this->determineFieldName($document->documentType->key);

            return DocumentAttachment::create(
                fieldName: $fieldName,
                data: $processedImage['data'],
                filename: $processedImage['filename'],
                mime: $processedImage['mime'],
                path: $imagePath
            );

        } catch (\Throwable $e) {
            dd($e);
            return null;
        }
    }

    private function buildDocumentPath(string $path): string
    {
        return self::DOCUMENT_STORAGE_PATH.$path;
    }

    private function resizeDocumentImage(string $imageData, string $mimeType, string $filename): array
    {
        return resolve(MediaService::class)->resizeImage(
            imageData: $imageData,
            mimeType: $mimeType,
            filename: $filename,
            maxSizeBytes: self::IDWISE_MAX_IMAGE_SIZE_BYTES,
            minWidth: self::IDWISE_MIN_IMAGE_WIDTH,
            minHeight: self::IDWISE_MIN_IMAGE_HEIGHT,
            compressionQualities: self::IDWISE_COMPRESSION_QUALITIES
        );
    }

    private function executeJourneyUpload(string $referenceNumber, array $preparedDocuments, string $flowId): ?JourneyResult
    {
        $iso = $this->getIso();

        return resolve(IDWiseService::class)
            ->setCredentials($iso)
            ->uploadDocumentsJourney($flowId, $referenceNumber, $preparedDocuments);
    }

    private function cleanupUploadedDocuments(array $toDelete): void
    {
        foreach ($toDelete['models'] as $document) {
            $document->delete();
        }

        Storage::delete($toDelete['paths']);
    }

    private function fetchTemporaryDocuments(string $modelClass, int $modelId): Collection
    {
        return TemporaryUserDocument::query()
            ->where('documentable_id', $modelId)
            ->where('documentable_type', $modelClass)
            ->with(['documentType'])
            ->get();
    }

    private function getCorporateModelsToProcess(Company $company): array
    {
        return [
            'user' => [
                'model' => User::class,
                'ids' => [$this->user->id],
            ],
            'holders' => [
                'model' => CompanyHoldersOwners::class,
                'ids' => $company->companyHoldersOwners()->pluck('id')->toArray(),
            ],
            'managers' => [
                'model' => CompanyManager::class,
                'ids' => $company->companyManagers()->pluck('id')->toArray(),
            ],
            'signatories' => [
                'model' => CompanyAuthorizedSignatory::class,
                'ids' => $company->companySignatories()->pluck('id')->toArray(),
            ],
            'individuals' => [
                'model' => CompanyAuthorizedIndividual::class,
                'ids' => $company->companyIndividuals()->pluck('id')->toArray(),
            ],
        ];
    }

    private function getIso(): string
    {
        return $this->user->application->affiliateWebsite->iso;
    }

    private function isCorporateApplication(): bool
    {
        return $this->user->application->appType->name === AppType::CORPORATE;
    }

    private function isSupportedMimeType(string $mimeType): bool
    {
        return in_array($mimeType, self::SUPPORTED_MIME_TYPES, true);
    }

    private function determineFieldName(string $documentTypeKey): string
    {
        return in_array($documentTypeKey, self::BACK_IMAGE_FIELD_TYPES, true)
            ? 'image2'
            : 'image';
    }

    private function groupDocumentsByStep(Collection $documents): Collection
    {
        static $othersCount = 0;

        $appType = strtolower($this->user->application->appType->name ?? '');
        $entity = strtolower($this->user->application?->affiliateWebsite?->iso);
        $stepMapping = $this->getStepMapping();

        return $documents->groupBy(function ($doc) use (&$othersCount, $appType, $entity, $stepMapping) {
            $documentKey = $doc->documentType->key ?? null;
            $entitySteps = $stepMapping[$appType][$entity] ?? [];

            foreach ($entitySteps as $stepId => $documentKeys) {
                if (in_array($documentKey, $documentKeys, true)) {
                    return $stepId;
                }
            }

            return ++$othersCount === 1 ? '30' : '40';
        });
    }

    private function getStepMapping(): array
    {
        return [
            'individual' => [
                'global' => [
                    '10' => ['id_card_1', 'id_card_2'],
                    '20' => ['utility_bill', 'utility_bills'],
                ],
                'au' => [
                    '10' => ['id_card_1', 'id_card_2'],
                    '20' => ['utility_bill', 'utility_bills'],
                ],
                'jo' => [
                    '10' => ['id_card_1', 'id_card_2'],
                    '20' => ['utility_bill', 'utility_bills'],
                ],
                'africa' => [
                    '10' => ['id_card_1', 'id_card_2'],
                    '20' => ['utility_bill', 'utility_bills'],
                ],
                'cyprus' => [
                    '10' => ['id_card_1', 'id_card_2'],
                    '20' => ['utility_bill', 'utility_bills'],
                ],
            ],
            'corporate' => [
                'jo' => [
                    '10' => ['id_card_1', 'id_card_2', 'passport', 'back_of_the_proof_of_identification', 'back_of_the_proof_of_identification_holders'],
                    '20' => ['utility_bill', 'utility_bills'],
                ],
                'global' => [
                    '10' => ['id_card_1', 'id_card_2', 'passport', 'back_of_the_proof_of_identification', 'back_of_the_proof_of_identification_holders'],
                    '20' => ['utility_bill', 'utility_bills'],
                ],
                'africa' => [
                    '10' => ['id_card_1', 'id_card_2', 'passport', 'back_of_the_proof_of_identification', 'back_of_the_proof_of_identification_holders'],
                    '20' => ['utility_bill', 'utility_bills'],
                ],
            ],
        ];
    }

    private function determineFlowId(Collection $documents, string $iso): ?string
    {
        if ($this->isCorporateApplication()) {
            return affiliate_config_key('idwise_corporate_journey_id', $iso);
        }

        $journeyType = $documents->count() > 2
            ? 'idwise_id_utility_journey_id'
            : 'idwise_id_only_journey_id';

        return affiliate_config_key($journeyType, $iso);
    }
}
