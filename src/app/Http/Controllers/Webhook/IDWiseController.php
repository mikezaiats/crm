<?php

namespace App\Http\Controllers\Webhook;

use App\Events\IDWise\IDWiseJourneyCompleted;
use App\Events\User\UserApplicationApproved;
use App\Helpers\MailHelper;
use Exception;
use App\Models\Role;
use App\Models\User;
use App\Models\Order;
use App\Models\Gender;
use GuzzleHttp\Client;
use App\Models\AmlResult;
use App\Models\OrderType;
use App\Models\UserExtra;
use App\Models\WebhookLog;
use App\Models\Application;
use App\Models\DocumentType;
use App\Models\UserDocument;
use Illuminate\Http\Request;
use App\Mail\RegisterWelcome;
use App\Models\TemporaryData;
use Illuminate\Support\Fluent;
use App\Models\UserDocumentReview;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Exception\GuzzleException;
use App\Jobs\RegisterWithLegalDocumentsJob;

class IDWiseController extends Controller
{
    protected array $status = [
        'Complete', // The journey has been successfully completed.
        'Incomplete', // The journey has not been completed yet (the user did not finish all steps)
        'Refer', // At least one of the steps has failed, and the journey needs to be referred for a manual review.
    ];

    private Request $request;

    private mixed $username;

    private mixed $password;

    private Client $client;

    private string $base64EncodedCredentials;

    private mixed $baseUrl;

    private mixed $finalStatus;

    private mixed $extractableDocuments;

    /**
     * Handle the incoming request.
     */
    public function __construct(Request $request)
    {
        $this->request = $request;
        $this->baseUrl = config('idwise.base_url');

        $this->extractableDocuments = [
            'Identity Card'
        ];

        $this->client = new Client();

        // add to webhook log
        $this->addToWebhookLogs();
    }

    /**
     * @return void
     */
    public function addToWebhookLogs(): void
    {
        try {
            WebhookLog::query()->create([
                'webhook_name' => 'IDWise',
                'webhook_url' => $this->request->url(),
                'response' => json_encode($this->request->all()),
            ]);
        } catch (Exception $e) {
            Log::error($e->getMessage());
        }
    }

    /**
     * Set API credentials based on the selected entity.
     */
    private function setCredentials(string $entity): void
    {
        $credentials = match ($entity) {
            'jsc' => [config('idwise.jo_username'), config('idwise.jo_password')],
            'asic' => [config('idwise.asic_username'), config('idwise.asic_password')],
            'africa' => [config('idwise.africa_username'), config('idwise.africa_password')],
            'cyprus' => [config('idwise.cyprus_username'), config('idwise.cyprus_password')],
            default => [config('idwise.global_username'), config('idwise.global_password')],
        };

        [$this->username, $this->password] = $credentials;
        $this->base64EncodedCredentials = base64_encode("{$this->username}:{$this->password}");
    }

    /**
     * @throws GuzzleException
     */
    public function store($entity = 'dev')
    {
        if (!config('idwise.status')) {
            return response()->json(['status' => 'success']);
        }

        // Set credentials based on entity
        $this->setCredentials($entity);

        $body = $this->request->input('body');
        $event = $this->request->input('event');

        $applicationId = $body['userId'] ?? null;
        $journeyId = $body['journeyId'] ?? null;
        $systemDecision = $body['systemDecision'] ?? null;
        $finalDecision = $body['finalDecision'] ?? null;

        if (!$applicationId || !$journeyId) {
            return response()->json(['status' => 'success']);
        }

        $data = $this->getJourneyResult($journeyId);

        if (empty($data)) {
            return response()->json(['status' => 'success']);
        }

        $user = User::query()
            ->where('application_id', $applicationId)
            ->with([
                'application.appType:id,name',
                'language:id,abbreviation',
            ])
            ->first();

        if (!$user) {
            return response()->json(['status' => 'success']);
        }

        IDWiseJourneyCompleted::dispatch($user, $data);

        $userId = $user->id;
        $verificationResult = $finalDecision ?? $systemDecision;

        $finalStatus = match ($verificationResult) {
            'Complete', 'Approved' => 'Approved',
            'Rejected' => 'Rejected',
            'Incomplete' => 'Incomplete',
            default => 'Pending',
        };

        // Update user's document verification status
        UserExtra::query()->updateOrCreate([
            'user_id' => $userId
        ], [
            'documents_verification' => $finalStatus,
            'idwise_journey_id' => $journeyId,
        ]);

        $this->finalStatus = $finalStatus;

        // Handle AML matches if available
        $this->storeAmlResult($data['aml']['matches'] ?? [], $userId);

        // Handle document storage if enabled
        if (config('idwise.store_documents')) {
            $documents = head($data['documents'] ?? []);
            $images = $documents['images'] ?? [];
            $frontImagePath = $images['front_image_path'] ?? null;
            $backImagePath = $images['back_image_path'] ?? null;

            if ($frontImagePath || $backImagePath) {
                $this->reviewDocuments($event, $finalStatus, $userId, $data['rule_results']);

                $this->storeDocuments($userId, $frontImagePath, $backImagePath);
            }
        }

        // Update missing profile information
        $this->storeMissingProfileInfo($user, $data);

        return response()->json(['status' => 'success']);
    }

    /**
     * @param array $matches
     * @param mixed $userId
     * @return void
     */
    private function storeAmlResult($matches, $userId): void
    {
        if (!empty($matches)) {
            $amlResult = $this->getAmlResult($matches);

            AmlResult::query()->updateOrCreate(
                ['user_id' => $userId],
                ['result' => $amlResult]
            );
        }
    }

    /**
     * @param mixed $event
     * @param mixed $finalStatus
     * @param mixed $userId
     * @param $rule_results
     * @return void
     */
    private function reviewDocuments(mixed $event, mixed $finalStatus, mixed $userId, $rule_results): void
    {
        if (in_array($event, ['Finished Journey', 'Manually Reviewed'])) {
            if ($finalStatus == 'Approved') {
                UserDocumentReview::query()->where('user_id', $userId)->delete();
            } else {
                UserDocumentReview::query()->updateOrCreate([
                    'user_id' => $userId,
                ], [
                    'user_id' => $userId,
                    'review' => $rule_results,
                ]);
            }
        }
    }

    /**
     * @param $userId
     * @param $frontImagePath
     * @param $backImagePath
     * @return void
     */
    private function storeDocuments($userId, $frontImagePath, $backImagePath): void
    {
        $document_types = DocumentType::query()->whereIn('key', ['id_card_1', 'id_card_2'])->pluck('id', 'key')->toArray();

        $user = User::query()
            ->where('id', $userId)
            ->with(['application'])
            ->first();

        $is_user_approved = $user->application->approved == '2' && $user->application->completed == '2';

        $images = [
            'id_card_1' => $frontImagePath,
            'id_card_2' => $backImagePath,
        ];

        // remove the null values
        $images = array_filter($images);

        # check if user already has documents
        $documents_check = UserDocument::query()->where('user_id', $userId)->whereIn('document_type_id', array_values($document_types))->get();
        $documents_check_count = $documents_check->count();
        $old = $new = [];

        if ($is_user_approved && $documents_check_count > 0) {
            foreach ($documents_check as $document) {
                $old['user_documents'][$document->type] = $document->path;
            }
        }

        foreach ($images as $key => $value) {
            $uri = "$this->baseUrl/image/$value";
            $documents_data = [
                'user_id' => $userId,
                'document_type_id' => $document_types[$key],
                'type' => $key,
            ];

            try {
                $response = $this->client->get($uri, [
                    'headers' => [
                        'Authorization' => 'Basic ' . $this->base64EncodedCredentials,
                    ],
                ])->getBody()->getContents();

                Storage::put("/storage/user-documents/$value.jpg", $response);
                $documents_data['path'] = "$value.jpg";

                if ($is_user_approved && $documents_check_count > 0) {
                    $new['user_documents'][$key] = $documents_data['path'];
                } else {
                    UserDocument::query()->updateOrCreate([
                        'user_id' => $documents_data['user_id'],
                        'document_type_id' => $documents_data['document_type_id'],
                    ], $documents_data);
                }
            } catch (Exception | GuzzleException) {
                // do nothing
            }
        }

        $role_id = Role::assigneeBasedWorkflow('order', 'update_profile_documents', $user->application->affiliate_website_id);

        $order = null;
        if ($is_user_approved && $documents_check_count > 0 && !empty($old) && !empty($new)) {
            // if user approved, we will create update profile documents order
            $order = Order::query()->updateOrCreate([
                'user_id' => $userId,
                'application_id' => $user->application_id,
                'order_type_id' => OrderType::query()->where('key', 'update_profile_documents')->value('id'),
                'status' => Order::STATUS_PENDING,
            ], [
                'role_id' => $role_id->id,
                'executed_by' => $user->id,
                'ip_address' => ip_address(),
            ]);

            $table_name = 'user_documents';
            $temp_data = TemporaryData::firstOrNew(['user_id' => $user->id, 'table_name' => $table_name]);
            $temp_data->user_id = $user->id;
            $temp_data->application_id = $user->application_id;
            $temp_data->table_name = $table_name;
            $temp_data->ip_address = ip_address();
            $temp_data->order_id = $order->id;
            foreach ($old as $key => $value) {
                $old_diff[$key] = json_encode(array_diff_assoc($value, $new[$key]));
                $new_diff[$key] = json_encode(array_diff_assoc($new[$key], $value));
            }
            $temp_data->old = json_encode($old_diff);
            $temp_data->new = json_encode($new_diff);
            $temp_data->save();
        } elseif ($user->isMobileReferral()) {
            // if user not approved and register from mobile, we will create documents verification order
            // after this step, we will either make user able to deposit or place a pending order for CX approval

            $hasApprovedDocumentsOrder = Order::query()
                ->where('user_id', $userId)
                ->where('application_id', $user->application_id)
                ->where('order_type_id', OrderType::query()->where('key', 'documents_verification')->value('id'))
                ->where('status', '1')
                ->exists();

            if (!$hasApprovedDocumentsOrder && $user->application->completed == '0') {
                $order = Order::query()->updateOrCreate([
                    'user_id' => $userId,
                    'application_id' => $user->application_id,
                    'order_type_id' => OrderType::query()->where('key', 'documents_verification')->value('id'),
                    'status' => $this->finalStatus == 'Approved' ? '1' : '0',
                ], [
                    'role_id' => $role_id->id,
                    'executed_by' => $user->id,
                    'ip_address' => ip_address(),
                ]);

                if ($this->finalStatus == 'Approved') {
                    // update the user application status to approved and completed
                    $user->application->update([
                        'approved' => '1',
                        'completed' => '1',
                    ]);

                    UserApplicationApproved::dispatch($user->application);
                }
            }
        }

        if ($order?->wasRecentlyCreated && $order->status == '0') {
            MailHelper::sendOrderNotification($order);
        }

        if ($user) {
            Application::updateApplicationStrength('documents->' . $userId, $user);
        }
    }

    /**
     * @param User $user
     * @param array $idWiseData
     * @return void
     */
    private function storeMissingProfileInfo(User $user, array $data = []): void
    {
        if (blank($data)) {
            return;
        }

        $applicant = $data['applicant'] ?? [];
        $documents = $data['documents'] ?? [];

        if (blank($applicant) && blank($documents)) {
            return;
        }

        $user->loadMissing([
            'userExtra',
        ]);

        // Update main user profile information
        $applicantData = new Fluent($applicant);

        $userUpdateData = array_filter([
            'birthdate' => $user->birthdate ?: $applicantData->birth_date,
            'first_name' => $user->isAnonymous() ? $applicantData->first_name : null,
            'last_name' => $user->last_name ?: $applicantData->last_name,
            'gender_id' => $user->gender_id ?: Gender::query()->where('name', strtolower($applicantData->sex))->value('id'),
        ]);

        if (!blank($userUpdateData)) {
            $user->update($userUpdateData);

            if (isset($userUpdateData['first_name'], $userUpdateData['last_name'])) {
                // if the client uploads the documents before completing the registration
                // we will send the welcome email after updating the name (mobile case)
                // if client uploads the documents after registration, we already sent the welcome email (no action)
                dispatch(new RegisterWithLegalDocumentsJob(
                    userObj: $user,
                    mailer: new RegisterWelcome(user: $user, userLocale: $user->language?->abbreviation ?? 'en'),
                    appType: $user->application->appType->name
                ))->onQueue(config('queue.connections.database.queue_notify'));
            }
        }

        // Update user's extra native information from documents
        $userExtra = $user->userExtra;

        foreach ($documents as $document) {
            $stepTitle = $document['document_type'] ?? null;

            if (blank($stepTitle) || !in_array($stepTitle, $this->extractableDocuments)) {
                continue;
            }

            $extractedFields = $document['extracted_fields'] ?? [];

            $nativeFieldSets = [
                [
                    'first_name' => $extractedFields['First Name Native']['value'] ?? null,
                    'father_name' => $extractedFields['Father Name Native']['value'] ?? null,
                    'grandfather_name' => $extractedFields['Grandfather Name Native']['value'] ?? null,
                    'last_name' => $extractedFields['Last Name Native']['value'] ?? null,
                ],[
                    'first_name' => $extractedFields['First Name Native 2']['value'] ?? null,
                    'father_name' => $extractedFields['Father Name Native 2']['value'] ?? null,
                    'grandfather_name' => $extractedFields['Grandfather Name Native 2']['value'] ?? null,
                    'last_name' => $extractedFields['Last Name Native 2']['value'] ?? null,
                ]
            ];

            foreach ($nativeFieldSets as $fields) {
                if (blank($fields['first_name'])) {
                    continue;
                }

                $language = $this->detectLanguage($fields['first_name']);

                if (blank($language)) {
                    continue;
                }

                $userExtraNativeData = [];

                if ($language === 'ar') {
                    $userExtraNativeData = array_filter([
                        'first_name_ar' => blank($userExtra?->first_name_ar) ? $fields['first_name'] : null,
                        'second_name_ar' => blank($userExtra?->second_name_ar) ? $fields['father_name'] : null,
                        'third_name_ar' => blank($userExtra?->third_name_ar) ? $fields['grandfather_name'] : null,
                        'last_name_ar' => blank($userExtra?->last_name_ar) ? $fields['last_name'] : null,
                    ]);
                } elseif ($language === 'en') {
                    $userExtraNativeData = array_filter([
                        'first_name_en' => blank($userExtra?->first_name_en) ? $fields['first_name'] : null,
                        'second_name_en' => blank($userExtra?->second_name_en) ? $fields['father_name'] : null,
                        'third_name_en' => blank($userExtra?->third_name_en) ? $fields['grandfather_name'] : null,
                        'last_name_en' => blank($userExtra?->last_name_en) ? $fields['last_name'] : null,
                    ]);
                }

                if (!blank($userExtraNativeData)) {
                    $userExtra?->update($userExtraNativeData);
                }
            }
        }
    }

    /**
     * @param mixed $journeyId
     * @return mixed
     * @throws GuzzleException
     */
    private function getJourneyResult(mixed $journeyId): mixed
    {
        try {
            $uri = "$this->baseUrl/v2/get/$journeyId";

            $response = $this->client->get($uri, [
                'headers' => [
                    'Authorization' => 'Basic ' . $this->base64EncodedCredentials,
                ],
            ])->getBody()->getContents();

            return json_decode($response, true);
        } catch (Exception $e) {
        }

        return [];
    }

    /**
     * @param mixed $amlResult
     * @return array
     */
    private function getAmlResult(mixed $amlResult): array
    {
        $result_after_loop = [];
        foreach ($amlResult as $result) {
            foreach ($result['datasets'] as $dataset) {
                $result_after_loop[] = [
                    'dataset' => $dataset,
                    'score' => $result['score'],
                    'countries' => $result['countries'],
                ];
            }
        }

        usort($result_after_loop, function ($a, $b) {
            return $a['dataset'] <=> $b['dataset'];
        });

        return $result_after_loop;
    }

    /*
    * Detect the language of the name based on Arabic or English characters.
    *
    * @param string $name
    * @return string|null
    */
    private function detectLanguage(string $name)
    {
        if (preg_match('/[\x{0600}-\x{06FF}]/u', $name)) {
            return 'ar';
        } elseif (preg_match('/[a-zA-Z]/', $name)) {
            return 'en';
        }
    }
}
