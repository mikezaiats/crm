<?php

namespace App\Services;

use App\Enums\OrderStatusesEnum;
use App\Enums\OrderTypesEnum;
use App\Events\IDWise\IDWiseJourneyCompleted;
use App\Integrations\IDWise\DTOs\JourneyDocument;
use App\Integrations\IDWise\DTOs\JourneyResult;
use App\Integrations\IDWise\IDWiseReferenceNumberBuilder;
use App\Integrations\IDWise\IDWiseService;
use App\Jobs\StoreIDWiseMissingProfileInfoJob;
use App\Models\AmlResult;
use App\Models\Application;
use App\Models\Company;
use App\Models\DocumentType;
use App\Models\Order;
use App\Models\TemporaryData;
use App\Models\TemporaryUserDocument;
use App\Models\User;
use App\Models\UserDocument;
use App\Models\UserDocumentReview;
use App\Models\UserExtra;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentService
{
    public function __construct(
        protected IDWiseService $idwiseService,
        protected OrderService $orderService
    ) {
    }

    /**
     * Process IDWise verification results based on reference number.
     */
    public function processIDWiseVerification(JourneyResult $journeyResult, string $referenceNo, ?string $event = null): void
    {
        [$modelClass, $modelId] = IDWiseReferenceNumberBuilder::parse($referenceNo);

        if ($modelClass == Application::class) {
            $model = User::query()->firstWhere('application_id', $modelId);
        } else {
            $model = $modelClass::query()->find($modelId);
        }

        if (!$model) {
            throw new Exception('Model not found.');
        }

        if (!$journeyResult->getFinalStatus()) {
            throw new Exception('Invalid verification status.');
        }

        // for Individual Users
        if ($model instanceof User) {
            $this->storeAmlResults($model, $journeyResult);
            $this->updateUserExtraData($model, $journeyResult);
            $this->reviewDocuments($model, $journeyResult, $event);
            $this->storeIndividualDocuments($model, $journeyResult);
            StoreIDWiseMissingProfileInfoJob::dispatch($model->id, $journeyResult);
            IDWiseJourneyCompleted::dispatch($model, $journeyResult->toArray());
        } else {
            // for Corporate Applications (Company, Manager, Holder, Individual, Signatory, etc)
            $this->storeCorporateDocuments($model, $journeyResult);
        }
    }

    /**
     * Update user extra data with verification status and journey ID.
     */
    private function updateUserExtraData(User $user, JourneyResult $journeyResult): void
    {
        UserExtra::query()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'documents_verification' => $journeyResult->getFinalStatus(),
                'idwise_journey_id' => $journeyResult->journeyId,
            ]
        );
    }

    /**
     * Store AML results from IDWise journey.
     */
    private function storeAmlResults(User $model, JourneyResult $journeyResult): void
    {
        $matches = $journeyResult->getAmlMatches();

        if (empty($matches)) {
            return;
        }

        $amlResult = [];

        foreach ($matches as $result) {
            foreach ($result['datasets'] as $dataset) {
                $amlResult[] = [
                    'dataset' => $dataset,
                    'score' => $result['score'],
                    'countries' => $result['countries'],
                ];
            }
        }

        usort($amlResult, fn ($a, $b) => $a['dataset'] <=> $b['dataset']);

        AmlResult::query()->updateOrCreate(
            ['user_id' => $model->id],
            ['result' => $amlResult]
        );
    }

    /**
     * Review documents based on journey event and status.
     */
    public function reviewDocuments(User $user, JourneyResult $journeyResult, string $event): void
    {
        if (!in_array($event, ['Finished Journey', 'Manually Reviewed'])) {
            return;
        }

        if ($journeyResult->getStatus()->isApproved()) {
            UserDocumentReview::query()
                ->where('user_id', $user->id)
                ->delete();
        } else {
            UserDocumentReview::query()->updateOrCreate([
                'user_id' => $user->id,
            ], [
                'review' => $journeyResult->getRawData('rule_results'),
            ]);
        }
    }

    /**
     * Store documents for a user from IDWise journey.
     */
    public function storeIndividualDocuments(User $user, JourneyResult $journeyResult): void
    {
        $isUserApproved = $this->isUserApproved($user);

        $oldDocumentPaths = [];
        $newDocumentPaths = [];

        foreach ($journeyResult->documents as $document) {
            $images = $this->mapDocumentImages($document, $user);

            if (empty($images)) {
                continue;
            }

            $documentTypeIds = $this->getDocumentTypeIds($images);

            $existingDocuments = UserDocument::query()
                ->where('user_id', $user->id)
                ->whereIn('document_type_id', array_values($documentTypeIds))
                ->get();

            // Collect existing document paths before storing new ones
            foreach ($existingDocuments as $existingDocument) {
                $oldDocumentPaths['user_documents'][$existingDocument->type] = $existingDocument->path;
            }

            // Store new documents if user is not approved or has no existing documents
            $shouldStoreDocuments = !$isUserApproved || $existingDocuments->isEmpty();

            if ($shouldStoreDocuments) {
                foreach ($images as $type => $imagePath) {
                    $filename = $this->downloadAndStoreImageFromIDWise($imagePath, 'user-documents', $user->application?->affiliateWebsite?->iso);
                    $savedPath = $this->saveUserDocument($user, $type, $filename);

                    if ($savedPath) {
                        $newDocumentPaths['user_documents'][$type] = $savedPath;
                    }
                }
            }
        }

        // Handle document update orders for approved users
        $hasDocumentChanges = !empty($oldDocumentPaths) && !empty($newDocumentPaths);

        if ($isUserApproved && $hasDocumentChanges) {
            $order = $this->orderService->createOrder(
                user: $user,
                orderTypeKey: OrderTypesEnum::UPDATE_PROFILE_DOCUMENTS,
                status: OrderStatusesEnum::PENDING
            );

            if ($order) {
                $this->storeDocumentChanges($order, $oldDocumentPaths, $newDocumentPaths);
            }
        } elseif ($user->isMobileReferral()) {
            $status = $journeyResult->getFinalStatus() === 'Approved'
                ? OrderStatusesEnum::APPROVED
                : OrderStatusesEnum::PENDING;

            $this->orderService->createOrder(
                user: $user,
                orderTypeKey: OrderTypesEnum::DOCUMENTS_VERIFICATION,
                status: $status
            );
        }

        Application::updateApplicationStrength('documents->'.$user->id, $user);
    }

    /**
     * Store documents for any corporate entity (Company, Manager, Holder, Individual, Signatory, etc).
     */
    public function storeCorporateDocuments(Model $model, JourneyResult $journeyResult): void
    {
        $affiliateWebsite = $this->getAffiliateWebsite($model);
        $directory = $this->getCorporateDocumentDirectory($model);

        foreach ($journeyResult->documents as $document) {
            $images = $this->mapDocumentImages($document, $model);

            if (empty($images)) {
                continue;
            }

            foreach ($images as $type => $imagePath) {
                $filename = $this->downloadAndStoreImageFromIDWise($imagePath, $directory, $affiliateWebsite);
                $this->saveCorporateDocument($model, $type, $filename);
            }
        }
    }

    /**
     * Get document type IDs for the given image keys.
     */
    private function getDocumentTypeIds(array $images): array
    {
        return DocumentType::query()
            ->whereIn('key', array_keys($images))
            ->pluck('id', 'key')
            ->toArray();
    }

    /**
     * Check if user is approved and completed.
     */
    private function isUserApproved(User $user): bool
    {
        return $user->application->approved == Application::APPROVED
            && $user->application->completed == Application::COMPLETED;
    }

    /**
     * Save a user document to storage and database.
     */
    public function saveUserDocument(User $user, string $type, ?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        $documentTypeId = DocumentType::query()
            ->where('key', $type)
            ->value('id');

        if (!$documentTypeId) {
            return null;
        }

        UserDocument::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'document_type_id' => $documentTypeId,
            ],
            [
                'type' => $type,
                'path' => $path,
            ]
        );

        return $path;
    }

    /**
     * Get the document model class for a corporate entity.
     */
    private function getCorporateDocumentModel($model): ?string
    {
        $mappings = [
            'App\Models\CompanyHoldersOwners' => 'App\Models\CompanyHoldersOwnersDocument',
            'App\Models\CompanyManager' => 'App\Models\CompanyManagerDocument',
            'App\Models\CompanyAuthorizedIndividual' => 'App\Models\CompanyAuthorizedIndividualDocument',
            'App\Models\CompanyAuthorizedSignatory' => 'App\Models\CompanyAuthorizedSignatoryDocument',
            'App\Models\Company' => 'App\Models\CompanyDocument',
        ];

        return $mappings[$model::class] ?? null;
    }

    /**
     * Store document changes in temporary data for order review.
     */
    public function storeDocumentChanges(Order $order, array $oldDocuments, array $newDocuments): void
    {
        $oldDiff = array_diff_assoc($oldDocuments['user_documents'] ?? [], $newDocuments['user_documents'] ?? []);
        $newDiff = array_diff_assoc($newDocuments['user_documents'] ?? [], $oldDocuments['user_documents'] ?? []);

        $tempData = TemporaryData::query()->firstOrNew([
            'order_id' => $order->id,
        ]);

        $tempData->old = json_encode($oldDiff);
        $tempData->new = json_encode($newDiff);
        $tempData->save();
    }

    /**
     * Get the foreign key name for the relationship.
     */
    private function getForeignKey(string $docModel, $model): string
    {
        $relationName = Str::camel(class_basename($model));
        $instance = new $docModel();

        if (method_exists($instance, $relationName)) {
            return $instance->{$relationName}()->getForeignKeyName();
        }

        return Str::snake(class_basename($model)).'_id';
    }

    /**
     * Map document to image paths based on document type.
     */
    private function mapDocumentImages(JourneyDocument $document, ?Model $model = null): array
    {
        $tempUploadedDocumentTypes = TemporaryUserDocument::query()
            ->whereMorphedTo('documentable', $model)
            ->withTrashed()
            ->latest()
            ->pluck('type')
            ->unique()
            ->toArray();

        $documentType = match (true) {
            in_array('passport', $tempUploadedDocumentTypes) => 'Passport',
            in_array('id_card_1', $tempUploadedDocumentTypes) => 'Identity Card',
            default => $document->documentType,
        };

        $detectBackPassportName =
            in_array('back_of_the_proof_of_identification', $tempUploadedDocumentTypes) ? 'back_of_the_proof_of_identification' :
            (in_array('back_of_the_proof_of_identification_holders', $tempUploadedDocumentTypes) ? 'back_of_the_proof_of_identification_holders' :
                null);

        return match ($document->stepTitle) {
            'ID Document', 'Document' => match ($documentType) {
                'Passport' => [
                    'passport' => $document->frontImagePath,
                    $detectBackPassportName => $document->backImagePath,
                ],
                default => [
                    'id_card_1' => $document->frontImagePath,
                    'id_card_2' => $document->backImagePath,
                ],
            },
            'Proof of Address' => [
                'utility_bill' => $document->frontImagePath,
            ],
            default => []
        };
    }

    /**
     * Get the storage directory for corporate documents.
     */
    private function getCorporateDocumentDirectory($model): string
    {
        $directories = [
            'App\Models\CompanyHoldersOwners' => 'user-documents',
            'App\Models\CompanyManager' => 'manager-documents',
            'App\Models\CompanyAuthorizedIndividual' => 'individual-documents',
            'App\Models\CompanyAuthorizedSignatory' => 'signatory-documents',
            'App\Models\Company' => 'company-documents',
        ];

        return $directories[$model::class] ?? 'user-documents';
    }

    /**
     * Get affiliate website ISO from corporate model.
     */
    private function getAffiliateWebsite($model): ?string
    {
        // Try to get affiliate website through company relationship
        if (method_exists($model, 'company')) {
            return $model->company?->application?->affiliateWebsite?->iso;
        }

        // If model is Company, get directly
        if ($model instanceof Company) {
            return $model->application?->affiliateWebsite?->iso;
        }

        return null;
    }

    /**
     * Save a corporate document to storage and database.
     */
    private function saveCorporateDocument(Model $model, string $type, ?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        $docModel = $this->getCorporateDocumentModel($model);

        if (!$docModel) {
            return null;
        }

        $foreignKey = $this->getForeignKey($docModel, $model);

        try {
            $docModel::query()->updateOrCreate(
                [
                    $foreignKey => $model->id,
                    'type' => $type,
                ],
                [
                    'path' => $path,
                ]
            );

            return $path;
        } catch (Exception $exception) {
            report_error(['table_name' => 'document_store_image'], $exception);

            return null;
        }
    }

    /**
     * Download image from IDWise and store it in the specified directory.
     */
    private function downloadAndStoreImageFromIDWise(?string $imagePath, string $directory, ?string $affiliateWebsite = null): ?string
    {
        if (!$imagePath) {
            return null;
        }

        try {
            $imageContent = $this->idwiseService
                ->setCredentials($affiliateWebsite)
                ->downloadImage($imagePath);

            if (!$imageContent) {
                return null;
            }

            $filename = "$imagePath.jpg";
            Storage::put("/storage/{$directory}/{$filename}", $imageContent);

            return $filename;
        } catch (Exception $exception) {
            report_error(['table_name' => 'document_download_idwise_image'], $exception);

            return null;
        }
    }
}
