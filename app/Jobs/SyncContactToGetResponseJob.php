<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use App\Services\GetResponseService;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Propaganistas\LaravelPhone\PhoneNumber;
use Exception;
use App\Traits\TracksJobMemory;

class SyncContactToGetResponseJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    public $tries = 3;

    public $backoff = [60, 120, 180];

    public $timeout = 120;

    /**
     * Create a new job instance.
     *
     * @param User $user
     */
    public function __construct(public User $user)
    {
        $this->onQueue(config('queue.queues_names.web.third_party'));
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $this->startMemoryTracking();
        try {
            if (is_local_env()) {
                return;
            }

            // default campaign id, all leads
            $targetedCampId = '7x';

            $user = User::query()->with([
                'application.appRelation.followerApplication.mainUser',
                'application.appRelation.closerApplication.mainUser',
                'application.appType:id,display_name',
                'application.affiliateWebsite.regulationEntity:id,name',
                'country:id,name,country_code',
                'userCitizenship:id,name',
                'language:id,name',
                'latestLogin'
            ])->find($this->user->id);

            if (!$user) {
                return;
            }

            $application = $user->application;
            $email = $user->email;
            $getResponseService = new GetResponseService();

            // Get custom fields
            $customFields = $getResponseService->getCustomFields();
            if (!is_array($customFields) || array_key_exists('error', $customFields)) {
                throw new Exception('Error getting custom fields from GetResponse');
            }

            $customFieldArray = [];
            foreach ($customFields as $field) {
                $customFieldArray[$field['name']] = [
                    'id' => $field['customFieldId'],
                    'format' => $field['format'],
                    'values' => $field['values'],
                ];
            }

            if (!$customFieldArray) {
                return;
            }

            $mainFieldValues = [
                'name' => $user->getUserHolderName(),
                'email' => $email,
                'campaign' => ['campaignId' => $targetedCampId],
            ];

            $customFieldValues = $this->getCustomFieldValues($customFieldArray, $user);

            $data = array_merge(array_filter($mainFieldValues), array_filter($customFieldValues));

            // Check if the user is already in the campaign
            $contact = $getResponseService->getContactByEmailAndCampaignId($email, $targetedCampId);

            if ($contact) {
                if (array_key_exists('contactId', $contact)) {
                    $getResponseService->updateContactById($contact['contactId'], $contact);
                }
            } else {
                if (isset($customFieldArray['registration_date'])) {
                    // registration_date
                    $data['customFieldValues'][] = [
                        'customFieldId' => $customFieldArray['registration_date']['id'],
                        'value' => [$application->created_at->format('Y-m-d H:i:s')]
                    ];
                }

                $getResponseService->createContact($data);
            }
        } finally {
            $this->stopMemoryTracking();
        }
    }

    /**
     * Get custom field values for GetResponse.
     *
     * @param array $customFieldArray
     * @param User $user
     * @param mixed $application
     * @return array
     */
    private function getCustomFieldValues($customFieldArray, $user)
    {
        $application = $user->application;

        if (!$application) {
            return [];
        }

        $customFieldValues = [];

        $valid_phone = (new PhoneNumber($user->phone, $user->country?->country_code))->isValid();

        $fieldsToCheck = [
            'entity' => $application?->affiliate_website_id ? $application?->getRegulatedEntity() : null, // entity
            'app_type' => $application?->appType?->display_name, // app_type
            'id_application' => $user->application_id, // id_application
            'phone' => $valid_phone && $user->phone ? convert_to_e164($user->phone) : null, // phone_number
            'user_country' => $user->country_id ? $user->country->name : null, // country
            'citizen' => $user->citizenship_id ? $user->userCitizenship?->nationality : null, // citizenship
            'birthdate' => is_valid_date($user->birthdate) ? $user->birthdate : null, // birthdate
            'age' => is_valid_date($user->birthdate) ? now()->diffInYears($user->birthdate) : null, // age
            'gender' => $user->gender_id ? ($user->gender_id == 1 ? 'Male' : 'Female') : null , // gender
            'account_manager' => $application->appRelation ? $application->getAppAccountManagerName() : null, // account_manager
            'preferred_language' => $user->language?->name == 'Arabic' ? 'Arabic' : 'English', // preferred_language
            'last_login_date' => $user->latestLogin?->created_at?->format('Y-m-d H:i:s') ?? null, // last_login_date
            'first_deposit_date' => $application->firstDeposit?->executed_at?->format('Y-m-d H:i:s') ?? null, // first_deposit_date
            'verification_status' => $application->approved == 2 ? 'Verified' : 'Unverified', // verification_status
            'application_status' => $application->disabledApplication ? 'disabled' : ($application->archivedApplication ? 'archived' : 'active'), // application_status
            'source_name' => $application->referral_value_id ?? null, // source_name
        ];

        foreach ($fieldsToCheck as $field => $value) {
            if (array_key_exists($field, $customFieldArray) && !blank($value)) {
                $customFieldValues['customFieldValues'][] = [
                    'customFieldId' => $customFieldArray[$field]['id'],
                    'value' => [$value]
                ];
            }
        }

        return $customFieldValues;
    }
}
