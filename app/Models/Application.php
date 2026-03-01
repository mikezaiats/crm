<?php

namespace App\Models;

use App\Services\TradingGroupEligibilityService;
use App\Traits\WithCustomFileUploads;
use App\Models\Scopes\ApplicationScopes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;
use Carbon\Carbon;
use App\Helpers\MailHelper;
use App\Traits\ActivityLog;
use App\Helpers\IngotHelper;
use App\Mail\RegisterWelcome;
use App\Traits\TimezoneAware;
use App\Enums\ApplicationEnum;
use App\MetaTrader\MetaTrader4;
use App\MetaTrader\MetaTrader5;
use App\Mail\CompleteApplication;
use App\Mail\RegisterWelcomeDemo;
use App\Helpers\LeadsAssignHelper;
use Illuminate\Support\Facades\DB;
use App\Events\User\UserRegistered;
use App\Events\KYC\FullKYCCompleted;
use App\Interfaces\CommentInterface;
use Illuminate\Support\Facades\Mail;
use App\Enums\DatabaseConnectionsEnum;
use App\Events\User\UserPhoneVerified;
use App\Interfaces\RecipientInterface;
use App\Jobs\IdwiseUploadTemporaryUserDocumentJob;
use Illuminate\Database\Eloquent\Model;
use App\Libraries\Mt5Api\MTEnUsersRights;
use App\Models\MTSync\Real\MTRealAccount;
use App\Jobs\RegisterWithLegalDocumentsJob;
use App\Mail\CompletePreApprovedApplication;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Repositories\AffiliateWebsiteConfigRepository;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Models\IngotAe\Registration as IngotAeRegistration;
use App\Models\Cellxpert\Registration as CellxpertRegistration;
use App\Repositories\Interfaces\UserPreferenceRepositoryInterface;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasGraphRelationships;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use App\Models\Cellxpert\Account as CellxpertAccount;
use App\Jobs\MailingJob;
use Illuminate\Support\Str;

class Application extends Model implements RecipientInterface, CommentInterface
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;
    use HasGraphRelationships;
    use WithCustomFileUploads;
    use ApplicationScopes;

    public static $profileKeys = [
        'profile-information',
        'documents',
        'ib-offer',
        'client-eligibility',
        'company-profile',
        'company-holders',
        'company-owners',
    ];

    public const NOT_COMPLETED = '0';

    public const SIMI_COMPLETED = '1';

    public const COMPLETED = '2';

    public const NOT_APPROVED = '0';

    public const SIMI_APPROVED = '1';

    public const APPROVED = '2';

    public const REJECTED = '-1';

    public const APP_STATUSES_CRM_FILTER = [
        'approved' => [
            'completed' => '2',
            'approved' => '2',
        ],
        'pre-approval' => [
            'completed' => '2',
            'approved' => '1',
        ],
        'incomplete' => [
            'completed' => '0',
        ],
        'rejected' => [
            'approved' => '-1',
        ],
        'rejected-pre-approval' => [
            'completed' => '0',
            'approved' => '1',
        ],
    ];

    public const APP_STATUSES_CLIENT_FILTER = [
        'approved' => [
            'completed' => '2',
            'approved' => '2',
        ],
        'incomplete' => [
            'completed' => '0',
        ],
        'rejected' => [
            'approved' => '-1',
        ],
    ];

    protected $guarded = ['id'];

    protected $appends = ['profile_strength_percentage'];

    protected $perPage = 50;

    protected static function booted(): void
    {
        static::deleting(function ($application) {
            // delete user and their child relations
            foreach ($application->user()->get() as $user) {
                foreach ($user->tickets()->get() as $ticket) {
                    $ticket->ticketConversations()->delete();
                    $ticket->ticketLogs()->delete();
                }
                $user->tickets()->delete();

                foreach ($user->complaints()->get() as $complaint) {
                    $complaint->complaintConversations()->delete();
                    $complaint->complaintLogs()->delete();
                }
                $user->complaints()->delete();

                $user->webinarUsers()->delete();
                $user->userExtra()->delete();

                foreach ($user->watchLists()->get() as $list) {
                    $list->WatchListApplications()->delete();
                    $list->WatchListMtAccounts()->delete();
                }

                $user->pageViews()->delete();
                $user->watchLists()->delete();
                $user->userDocument()->delete();
                $user->userLoginLog()->delete();
                $user->errorLogs()->delete();
                $user->sessions()->delete();
                $user->socialAccounts()->delete();
                $user->comments()->delete();
                $user->contacts()->delete();
                $user->userVerification()->delete();
                $user->assignedContacts()->update(['assigned_user_id' => null]);
                $user->assignedContactRequests()->update(['assigned_user_id' => null]);
                $user->assignedInstitutionalContactRequest()->update(['assigned_user_id' => null]);
                $user->userTermConfirmation()->delete();
            }
            $application->user()->delete();
            $application->exchanger()->delete();
            $application->referralLinksConfig()->delete();
            $application->applicationUtmData()->delete();

            // delete company and their child relations
            foreach ($application->company()->get() as $company) {
                $company->companyHoldersOwners()->delete();
            }
            $application->company()->delete();

            // delete orders and their child relations
            foreach ($application->orders()->get() as $order) {
                $order->orderLog()->delete();
            }
            $application->orders()->delete();

            // delete transactions and their child relations
            foreach ($application->transaction()->get() as $transaction) {
                $transaction->transactionAttachements()->delete();
                $transaction->transactionLogs()->delete();
            }
            $application->transaction()->delete();

            // delete mt accounts and their child relations
            foreach ($application->mtAccount()->get() as $mt_account) {
                $mt_account->transactionSenderMtAccount()->delete();
                $mt_account->transactionRecMtAccount()->delete();
                $mt_account->mtGroup()->update(['mt_account_id' => null]);
                $mt_account->ibOffer()->delete();
                $mt_account->watchListMtAccounts()->delete();
                $mt_account->mtGroupShareds()->delete();
            }

            $application->mtAccount()->delete();
            $application->appAvailableGroups()->delete();
            $application->appRelation?->logs()?->delete();
            $application->appRelation()->delete();
            $application->parentDealAppRelation()->update(['parent_app_id' => null]);
            $application->closeDealAppRelation()->update(['closer_app_id' => null]);
            $application->followDealAppRelation()->update(['follower_app_id' => null]);
            $application->userEligibility()->delete();
            $application->userEligibilityTrial()->delete();

            foreach ($application->appWallet()->get() as $wallet) {
                $wallet->appWalletDailies()?->delete();
            }
            $application->appWallet()->delete();

            $application->appPaymentBank()->delete();
            $application->appPaymentGateway()->delete();
            $application->comments()->delete();
            $application->temporaryData()->delete();
            $application->errorLogs()->delete();
            $application->trackAffiliateLinks()->delete();
            $application->contactReminderOwners()->delete();
            $application->contactReminderRecipients()->delete();
            $application->watchListApplications()->delete();
            $application->affiliateLinkKeyword()->delete();
            $application->appOpportunityOption()->delete();
            $application->manafApplication()->delete();
            $application->appParentRelations()->delete();
            $application->disabledApplication()->delete();
            $application->suspendedApplication()->delete();
            $application->archivedApplication()->delete();
            $application->mtGroupShareds()->delete();

            IngotAeRegistration::query()->where('application_id', $application->id)->delete();
        });
    }

    public static function updateApplicationStrength($form, User $user, $value = '1')
    {
        $user = User::find($user->id);

        # update application strength
        Application::query()->where('id', $user->application_id)->update(['profile_strength->' . $form => $value]);

        $application_strength = self::getApplicationStrength($user);
        if ($application_strength) {
            $order = $preApprovedStatus = false;
            $affWebsiteName = $user->application->affiliateWebsite->name ?? null;
            $preApproved = site_config('app_pre_approved', $affWebsiteName);

            $cs_role = Role::assigneeBasedWorkflow('order', 'application_verification', $user->application?->affiliate_website_id);

            $applicationVerificationOrderId = OrderType::query()->where('key', 'application_verification')->value('id');
            $isVerificationOrderExists = $user->application->orders()
                ->where('order_type_id', $applicationVerificationOrderId)
                ->whereIn('status', ['0', '1'])
                ->exists();

            $documentsVerificationOrderId = OrderType::query()->where('key', 'documents_verification')->value('id');
            $hasDocumentsVerificationOrder = $user->application->orders()
                ->where('order_type_id', $documentsVerificationOrderId)
                ->whereIn('status', ['0'])
                ->exists();

            // if agent is completed personal information and documents and term and conditions
            if (in_array($user->application->appType->name, Role::$agent_roles)) {
                $isCompanyDocumentsCompleted = true;
                if ($user->application->appType->name == AppType::AGENT_CORPORATE) {
                    $isCompanyDocumentsCompleted = $application_strength['strength_data']['company_documents'] == 1;
                }

                if ($user->application->completed == 0
                    && $application_strength['strength_data']['documents'][$user->id] == 1
                    && $application_strength['strength_data']['profile_information'][$user->id] == 1
                    && $isCompanyDocumentsCompleted
                ) {
                    Application::query()->where('id', $user->application_id)->update(['completed' => '1']);

                    // create new order
                    $order = Order::query()->create([
                        'user_id' => $user->id,
                        'application_id' => $user->application_id,
                        'role_id' => $cs_role->id,
                        'ip_address' => ip_address(),
                        'order_type_id' => $applicationVerificationOrderId,
                        'status' => Order::STATUS_PENDING,
                        'executed_by' => auth()->user()?->id ?? $user->id,
                    ]);
                }

                // if the agent is completed ib offer and already completed the personal information and documents and term and conditions
                if ($user->application->approved == 1 && $user->application->completed < 2
                    && $application_strength['strength_data']['ib_offer'] == '1'
                ) {
                    // update completed flag
                    Application::query()->where('id', $user->application_id)->update(['completed' => '2']);

                    // create new order
                    $order = Order::query()->create([
                        'user_id' => $user->id,
                        'application_id' => $user->application_id,
                        'role_id' => $cs_role->id,
                        'ip_address' => ip_address(),
                        'order_type_id' => OrderType::query()->where('key', 'complete_ib_offer')->value('id'),
                        'status' => Order::STATUS_PENDING,
                        'executed_by' => auth()->user()?->id ?? $user->id,
                    ]);
                }
            } elseif (
                $application_strength['strength_value'] == '100' &&
                !$hasDocumentsVerificationOrder &&
                ($user->application->completed != '2' || !$isVerificationOrderExists)) {
                if ($preApproved && $preApproved == 'yes') {
                    $preApprovedStatus = true;
                }

                // update completed flag
                $appData = [
                    'completed' => '2',
                ];
                if ($preApprovedStatus) {
                    $appData['approved'] = '1';
                }
                Application::query()->where('id', $user->application_id)->update($appData);

                // create new order
                $order = Order::query()->create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'role_id' => $cs_role->id,
                    'ip_address' => ip_address(),
                    'order_type_id' => $applicationVerificationOrderId,
                    'status' => Order::STATUS_PENDING,
                    'executed_by' => auth()->user()?->id ?? $user->id,
                ]);
            }

            if ($hasDocumentsVerificationOrder) {
                Application::query()
                    ->where('id', $user->application_id)
                    ->update([
                        'completed' => '1',
                    ]);
            }
        }

        if ($order) {
            try {
                // send complete account email to client
                $user_locale = $user->language->abbreviation ?? 'en';

                if ($preApprovedStatus) {
                    if (!self::isAppType('agent', $user) && !self::isAppType('referral', $user)) {
                        Mail::to($user->email)->locale($user_locale)->send(new CompletePreApprovedApplication($user, $user_locale));
                    }
                } else {
                    // don't send complete application email if the user is expo-dubai-2025 referral
                    if (!$user->application->isEligibleForDubaiExpo()) {
                        Mail::to($user->email)->locale($user_locale)->send(new CompleteApplication($user, $user_locale));
                    }
                }

                MailHelper::sendApplicationCompletionNotification($order);
            } catch (Throwable $e) {
            }
        }

        if ($user->application->completed == Application::COMPLETED && $user->application->approved < Application::APPROVED) {
            FullKYCCompleted::dispatch($user->application);
        }
    }

    public static function getAppProfileStrength(Application $application)
    {
        $strength = [];

        if ($application) {
            $strength_data = json_decode($application->profile_strength, true);
            $strength_value = 0;

            if ($strength_data) {
                foreach ($strength_data as $profile_form) {
                    if (is_array($profile_form)) {
                        $array_sum = 0;
                        foreach ($profile_form as $user_form) {
                            $array_sum += $user_form;
                        }
                        $strength_value += $array_sum / count($profile_form);
                    } else {
                        $strength_value += $profile_form;
                    }
                }

                if (count($strength_data)) {
                    $strength_value = round($strength_value / count($strength_data), 2) * 100;
                }

                $strength = [
                    'strength_data' => $strength_data,
                    'strength_value' => $strength_value,
                ];
            }
        }

        return $strength;
    }

    public static function prepareProfileStrength($accType, $ingotUser)
    {
        $profileStrength = [];

        $affiliateWebsiteId = $ingotUser->application?->affiliate_website_id;
        if ($affiliateWebsiteId && $accType) {
            $profileStrengthAttributes = ApplicationEnum::getProfileStrengthAttributes();

            // New profile strength template array
            $new_profile_strength = $profileStrengthAttributes[$affiliateWebsiteId][$accType];

            $userId = $ingotUser->id;

            foreach ($new_profile_strength as $key => $value) {
                if (in_array($key, ['profile_information', 'documents'])) {
                    $user_form_data[$userId] = $profileStrengthAttributes[$affiliateWebsiteId][$accType][$key];
                    $profileStrength[$key] = $user_form_data;
                } else {
                    $profileStrength[$key] = $value;
                }
            }

            # set old profile strength key values to new profile strength array
            # match keys
            $old_profile_strength = json_decode($ingotUser->application->profile_strength, true);

            if ($old_profile_strength) {
                foreach ($profileStrength as $key => $value) {
                    if (isset($old_profile_strength[$key])) {
                        $profileStrength[$key] = $old_profile_strength[$key];
                    }
                }
            }
        }

        return $profileStrength;
    }

    public static function getApplicationStrength(User $user)
    {
        $strength = [];

        if ($user->application) {
            $strength_data = self::query()->where('id', $user->application_id)->pluck('profile_strength')->first();
            if ($strength_data) {
                $strength_data = json_decode($strength_data, true);
                $strength_value = $req_data = 0;

                if ($strength_data) {
                    foreach ($strength_data as $profile_form => $profile_value) {
                        if (is_array($profile_value)) {
                            $array_sum = 0;
                            foreach ($profile_value as $user_form) {
                                $array_sum += $user_form;
                            }
                            $strength_value += $array_sum / count($profile_value);
                        } else {
                            $strength_value += $profile_value;
                        }
                        $req_data++;
                    }

                    if (count($strength_data) && $req_data > 0) {
                        $strength_value = round($strength_value / $req_data, 2) * 100;
                    }

                    $strength = [
                        'strength_data' => $strength_data,
                        'strength_value' => $strength_value,
                    ];
                } else {
                    $profile_strength = self::prepareProfileStrength($user->application->appType->name, $user);
                    $user->application->profile_strength = json_encode($profile_strength);
                    $user->application->save();

                    return self::getApplicationStrength($user);
                }
            }
        }

        return $strength;
    }

    public static function createUserApplication(
        $appData,
        $appType,
        $hasDefaultDemo = false,
        $hasDefaultReal = false
    ) {
        $referralGroups = $realLogin = $referralType = $referralValue = $ref_code = $source = null;

        $request = request();

        $roleIds = Role::query()->where('registrable', 1)->pluck('id', 'name')->toArray();

        $locale = ($appData['lang'] ?? locale()) ?? 'en';

        if (isset($appData['entityId'])) {
            $affiliateWebsiteId =
                AffiliateWebsite::query()->where('regulation_entity_id', $appData['entityId'])->value('id') ??
                AffiliateWebsite::query()->where('name', AffiliateWebsite::getDefaultAffiliateWebsiteName())->value('id');
        } else {
            $host = str_ireplace(['http://', 'https://'], '', $appData['host'] ?? $request->getHost());

            $affiliateWebsiteId = AffiliateWebsite::query()->where(function ($h) use ($host) {
                $h->where('name', $host)->orWhereJsonContains('aliases', $host);
            })->value('id');
        }

        $appTypeId = AppType::query()->where('name', $appType)->value('id');

        // preparing application data
        $applicationObj = [
            'app_type_id' => $appTypeId,
            'affiliate_website_id' => $affiliateWebsiteId,
        ];

        if (array_key_exists('referral', $appData) && !empty($appData['referral'])) {
            $applicationObj['referral_id'] = $appData['referral'];
            $ref_code = Referral::query()->where('id', $appData['referral'])->pluck('ref_code')->first();
        }

        if (array_key_exists('referral_value', $appData)) {
            $referralValue = $appData['referral_value'];
        }

        $referralData = IngotHelper::detectReferralSource($referralValue, $request->get('source'));

        if ($referralData && array_key_exists('referral_type', $referralData)) {
            $referralType = $referralData['referral_type'];

            if (in_array($referralType, ['other'])) {
                $applicationObj['referral_value_id'] = $appData['referral_value'];
            }

            if (in_array($referralType, ['referral']) && array_key_exists('referral_value_id', $appData)) {
                $applicationObj['referral_value_id'] = $appData['referral_value_id'];
            }
        }

        if (in_array($ref_code, ['campaign']) && !array_key_exists('lead_id', $referralData)) {
            $parent_name = null;
            $campaign_name = str_replace('/', '', $appData['campaign_name']) ?? null;
            $source = $appData['source'] ?? null;
            // extension will be within the source variable

            $parent_name = array_key_exists('parent_app_id', $referralData)
                ? Application::query()->with('mainUser')->find($referralData['parent_app_id'])->mainUser->full_name
                : null;

            // if there is a referral value trim referral has from source
            if ($referralData && $referralType != 'other') {
                $source = preg_replace('/^./', '', explode($referralValue, $source)[1]);
            }

            $applicationObj['referral_value_id'] = strtolower(implode('/', array_filter([$campaign_name, $parent_name, $source])));
        }

        $utmData = null;
        if (!empty($appData['utm_data'])) {
            // Normalize and validate UTM data
            $utmString = data_get($appData, 'utm_data', []);
            if (!is_array($utmString)) {
                parse_str(str_replace('%26', '&', $utmString), $utmString);
            }
            $utmData = array_filter($utmString);
        }

        // handle organic and campaign lead source
        if (empty($applicationObj['referral_id'])) {
            $hasFullUtm = Arr::has($utmData, ['utm_source', 'utm_medium', 'utm_campaign'])
                && filled($utmData['utm_source'])
                && filled($utmData['utm_medium'])
                && filled($utmData['utm_campaign']);

            // Fetch both referral IDs once
            $refIds = Referral::query()->whereIn('ref_code', ['campaign', 'organic'])->pluck('id', 'ref_code');

            $applicationObj['referral_id'] = $hasFullUtm ? ($refIds['campaign'] ?? null) : ($refIds['organic'] ?? null);
        }

        $application = Application::query()->create($applicationObj);

        if (!empty($utmData)) {
            $application->applicationUtmData()->create([
                'utm_data' => $utmData,
            ]);
        }

        // Generate Passwords
        $userPassword = $appData['password'] ?? random_password();
        $attachPassword = !isset($appData['password']);

        // Retrieve Role ID
        if (array_key_exists($appType, $roleIds)) {
            $role_id = $roleIds[$appType];
        } elseif ($appType == 'agent-corporate') {
            $role_id = $roleIds['agent'];
        } else {
            $role_id = $roleIds['client'];
        }

        $pref_lang = Language::query()
            ->when(is_numeric($locale), function ($q) use ($locale) {
                $q->where('id', $locale);
            }, function ($q) use ($locale) {
                $q->where('abbreviation', $locale);
            })
            ->value('id');

        $userPhone = convert_to_e164_with_hyphen($appData['phone'], $appData['post_code']);

        $location = geo_location();
        if ($location && isset($location->time_zone)) {
            $time_zone_name = $location->time_zone->name;
            $timezone_id = Timezone::query()->where('name', $time_zone_name)->value('id');
        }

        // preparing user data and add
        $userObj = User::query()->create([
            'email' => $appData['email'],
            'first_name' => $appData['first_name'] ?? 'client',
            'last_name' => $appData['last_name'] ?? null,
            'password' => bcrypt($userPassword),
            'application_id' => $application->id,
            'country_id' => $appData['country'],
            'citizenship_id' => !empty($appData['citizenship']) ? $appData['citizenship'] : null,
            'role_id' => $role_id,
            'pref_lang' => $pref_lang ?? null,
            'phone' => $userPhone,
            'birthdate' => $appData['birthdate'] ?? null,
            'timezone_id' => $timezone_id ?? null,
        ]);

        // add to history
        $userObj->passwords()->create(['password' => $userObj->password]);

        $userId = $userObj->id;

        // update the application profile strength
        $profileStrength = self::prepareProfileStrength($appType, $userObj);
        $application->profile_strength = json_encode((array) $profileStrength);
        $application->save();

        // dispatch cellxpert job
        if (array_key_exists('cxd', $appData)) {
            $cxd = $appData['cxd'];
            CellxpertRegistration::createNewRegistration($userObj, $cxd);
        }

        // preparing company data and add
        if (in_array($appType, AppType::$corporateAppTypes)) {
            $application->company()->create([
                'company_name' => $appData['company_name'],
                'company_type' => $appData['company_type'],
                'company_type_id' => $appData['company_type_id'],
                'country_id' => $appData['country_of_registration'] ?? $appData['country'],
            ]);
        }

        // add wallet if exists
        if ($appData && array_key_exists('wallet_currency', $appData) && !is_null($appData['wallet_currency'])) {
            $application->appWallet()->create([
                'currency_id' => $appData['wallet_currency'],
                'balance' => '00.00',
            ]);
        }

        if ($referralData
            && (array_key_exists('app_offer_scenario_group_id', $referralData)
            || array_key_exists('app_offer_id', $referralData)
            || array_key_exists('mt_group_shared_id', $referralData)
            || array_key_exists('group_ids', $referralData))
        ) {
            if (array_key_exists('app_offer_scenario_group_id', $referralData) && $referralData['app_offer_scenario_group_id']) {
                $application->appAvailableOffer()->create([
                    'app_offer_scenario_group_id' => $referralData['app_offer_scenario_group_id'],
                ]);
            }

            if (array_key_exists('app_offer_id', $referralData) && $referralData['app_offer_id']) {
                $application->appAvailableOffer()->create([
                    'app_offer_id' => $referralData['app_offer_id'],
                ]);
            }

            // add app available groups if agent referral has shared or Cellxpert
            if (array_key_exists('mt_group_shared_id', $referralData) && $referralData['mt_group_shared_id'] != null) {
                $shared_groups = MtGroupShared::query()->whereIn('id', (array) $referralData['mt_group_shared_id'])->get();
                if ($shared_groups) {
                    $sharedGroupRows = [];
                    foreach ($shared_groups as $sh) {
                        $sharedGroupRows[] = [
                            'mt_group_id' => $sh->mt_group_id,
                            'application_id' => $application->id,
                        ];
                    }

                    $application->appAvailableGroups()->createMany($sharedGroupRows);
                }
            }

            // add app available groups if agent referral
            if (array_key_exists('group_ids', $referralData) && $referralData['group_ids'] != null) {
                // filter available groups
                $referralGroups = MtGroup::query()->whereIn('id', (array) $referralData['group_ids'])->pluck('id')->toArray();

                $groupRows = [];
                foreach ($referralGroups as $groupId) {
                    $groupRows[] = [
                        'mt_group_id' => $groupId,
                        'application_id' => $application->id,
                    ];
                }
                $application->appAvailableGroups()->createMany($groupRows);
            }
        } elseif ($appData && array_key_exists('group_ids', $appData) && !blank($appData['group_ids'])) {
            if (is_array($appData['group_ids'])) {
                $custom_group_ids = $appData['group_ids'];
            } else {
                $custom_group_ids = explode(',', (string) $appData['group_ids']);
            }

            $referralGroups = MtGroup::query()->whereIn('id', (array) $custom_group_ids)->pluck('id')->toArray();

            $groupRows = [];
            foreach ($referralGroups as $groupId) {
                $groupRows[] = [
                    'mt_group_id' => $groupId,
                    'application_id' => $application->id,
                ];
            }
            $application->appAvailableGroups()->createMany($groupRows);
        }

        // prepare and add client eligibility questions
        $profileStrengthAttributes = ApplicationEnum::getProfileStrengthAttributes();
        $workFlow = $profileStrengthAttributes[$affiliateWebsiteId][$appType];
        if ($workFlow) {
            if (array_key_exists('client_eligibility', $workFlow)) {
                $q_type_1 = AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST;
                $q_type_2 = AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST;

                $q_count = 8;

                $userQuestions = AsicQuestion::query()
                    ->where('type', $q_type_1)
                    ->inRandomOrder()
                    ->take($q_count)
                    ->select('id')
                    ->union(
                        AsicQuestion::query()->where('type', $q_type_2)->inRandomOrder()->take(2)->select('id')
                    )
                    ->inRandomOrder()
                    ->pluck('id')
                    ->toArray();

                $questionRows = [];
                foreach ($userQuestions as $userQuestion) {
                    $question = [
                        'application_id' => $application->id,
                        'asic_question_id' => $userQuestion,
                        'created_at' => date('Y-m-d H:i:s'),
                    ];
                    $questionRows[] = $question;
                }
                UserEligibility::insert($questionRows);
            }

            if (array_key_exists('target_market_determination', $workFlow)) {
                $questionType = $appType === 'corporate'
                            ? AsicQuestion::TARGET_MARKET_DETERMINATION_CORPORATE
                            : AsicQuestion::TARGET_MARKET_DETERMINATION;

                $q_count = $appType === 'corporate' ? 10 : 15;

                $userQuestions = AsicQuestion::query()
                                    ->where('type', $questionType)
                                    ->inRandomOrder()
                                    ->take($q_count)
                                    ->pluck('id')
                                    ->toArray();

                $questionRows = [];
                foreach ($userQuestions as $userQuestion) {
                    $question = [
                        'application_id' => $application->id,
                        'asic_question_id' => $userQuestion,
                        'created_at' => date('Y-m-d H:i:s'),
                    ];
                    $questionRows[] = $question;
                }
                UserEligibility::insert($questionRows);
            }

            if (array_key_exists('questionnaire_for_client_risk', $workFlow)) {
                $questionType = $appType === 'corporate'
                            ? AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK_CORPORATE
                            : AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK;

                $userQuestions = AsicQuestion::query()->where('type', $questionType)->pluck('id')->toArray();

                $questionRows = [];
                foreach ($userQuestions as $userQuestion) {
                    $question = [
                        'application_id' => $application->id,
                        'asic_question_id' => $userQuestion,
                        'created_at' => date('Y-m-d H:i:s'),
                    ];
                    $questionRows[] = $question;
                }
                UserEligibility::insert($questionRows);
            }

            if (array_key_exists('trading_experience', $workFlow)) {
                $questionType = AsicQuestion::TRADING_EXPERIENCE;

                $userQuestions = AsicQuestion::query()->where('type', $questionType)->pluck('id')->toArray();
                $questionRows = [];

                foreach ($userQuestions as $userQuestion) {
                    $question = [
                        'application_id' => $application->id,
                        'asic_question_id' => $userQuestion,
                        'created_at' => date('Y-m-d H:i:s'),
                    ];
                    $questionRows[] = $question;
                }
                UserEligibility::insert($questionRows);
            }

            if (array_key_exists('investment_knowledge', $workFlow)) {
                $questionType = AsicQuestion::INVESTMENT_KNOWLEDGE;

                $userQuestions = AsicQuestion::query()->where('type', $questionType)->pluck('id')->toArray();
                $questionRows = [];

                foreach ($userQuestions as $userQuestion) {
                    $question = [
                        'application_id' => $application->id,
                        'asic_question_id' => $userQuestion,
                        'created_at' => date('Y-m-d H:i:s'),
                    ];
                    $questionRows[] = $question;
                }
                UserEligibility::insert($questionRows);
            }

            if (array_key_exists('ability_to_bear_losses', $workFlow)) {
                $questionType = AsicQuestion::ABILITY_TO_BEAR_LOSSES;

                $userQuestions = AsicQuestion::query()->where('type', $questionType)->pluck('id')->toArray();
                $questionRows = [];

                foreach ($userQuestions as $userQuestion) {
                    $question = [
                        'application_id' => $application->id,
                        'asic_question_id' => $userQuestion,
                        'created_at' => date('Y-m-d H:i:s'),
                    ];
                    $questionRows[] = $question;
                }
                UserEligibility::insert($questionRows);
            }
        }

        if ($appType == 'affiliate') {
            UserExtra::query()->create([
                'user_id' => $userId,
                'website' => $appData['website'] ?? null,
                'company' => $appData['company'] ?? null,
                'additional_info' => $appData['additional_info'] ?? null,
            ]);
        }

        if ($application->affiliateWebsite?->iso == 'au') {
            $retailClassificationOptionId = ClassificationOption::query()->where('key', 'retail')->value('id');
            if ($retailClassificationOptionId) {
                AppClassification::query()->create([
                    'application_id' => $application->id,
                    'classification_option_id' => $retailClassificationOptionId,
                ]);
            }
        }

        // add if has provider
        if (array_key_exists('provider_id', $appData) && !is_null($appData['provider_id'])) {
            SocialAccount::query()->create([
                'user_id' => $userObj->id,
                'provider_id' => $appData['provider_id'],
                'provider' => $appData['provider'],
                'access_token' => $appData['access_token'],
            ]);
        }

        // open real account
        $receive_mt_confirmation = $appData['receive_mt_confirmation'] ?? 0;
        if ($hasDefaultReal) {
            try {
                $isTestingUser = $userObj?->isTest();

                // get the default mt group for this entity
                $mtGroup = MtGroup::query()
                    ->active()
                    ->testingClassification($isTestingUser)
                    ->where([
                        'default_on_register' => 1,
                        'account_type' => 'real',
                        'affiliate_website_id' => $affiliateWebsiteId,
                    ])
                    ->with([
                        'tradingServer:id,prefix,name',
                    ])
                    ->first();

                if ($mtGroup) {
                    // generate new login based on numbering
                    $login = MtAccount::generateNewMetatraderLogin(
                        [
                            'platform' => 'mt5',
                            'user' => $userObj,
                        ],
                        prefix: $mtGroup->tradingServer->prefix,
                        trading_serve_name: $mtGroup->tradingServer->name,
                    );

                    $meta_trader = new MetaTrader5();
                    $meta_trader_pass = random_password();
                    $meta_trader_pass_phone = random_password();
                    $meta_trader_pass_inv = random_password();
                    $rights = MTEnUsersRights::USER_RIGHT_TRADE_DISABLED | MTEnUsersRights::USER_RIGHT_ENABLED | MTEnUsersRights::USER_RIGHT_PASSWORD;

                    // create a new account on metatrader
                    $realAccount = $meta_trader->createRealAccount([
                        'application_id' => $userObj->application_id,
                        'name' => $userObj->getEnglishUserName(),
                        'phone' => $userObj->getUserPhone(),
                        'address' => $userObj->getUserAddress() ?? '',
                        'city' => $userObj->getUserCity() ?? '',
                        'country' => $userObj->getUserCountry(),
                        'email' => $userObj->email,
                        'agent' => null,
                        'group' => $mtGroup->name,
                        'metatrader_password' => $meta_trader_pass,
                        'phone_password' => $meta_trader_pass_phone,
                        'investor_password' => $meta_trader_pass_inv,
                        'leverage' => $mtGroup->default_leverage ?? MtGroup::DEFAULT_LEVERAGE,
                        'ip_address' => ip_address() ?? '',
                        'remote_address' => $_SERVER['REMOTE_ADDR'] ?? '',
                        'send_reports' => $receive_mt_confirmation,
                        'deposit_amount' => 0,
                        'state' => '',
                        'zip' => '',
                        'status' => '',
                        'company' => $userObj->application->company?->lei_number ?? '',
                        'comment' => '',
                        'language' => '',
                        'lead_source' => $userObj->application->getLeadSource() ?? null,
                        'login' => $login,
                        'rights' => $rights,
                    ], $mtGroup);

                    $realAccount = json_decode((string) $realAccount, true);
                    if ($realAccount['status'] === 'success') {
                        $realLogin = $realAccount['data']['Login'];

                        // if account created, add it to DB
                        $newRealAccount = MtAccount::insertNewMtAccount('real', [
                            'login' => $realLogin,
                            'application_id' => $application->id,
                            'mt_group_id' => $mtGroup->id,
                            'send_reports' => $receive_mt_confirmation,
                        ]);

                        CellxpertAccount::createMtAccount($newRealAccount);

                        // if jsc client create wallet, want to create wallet account on same real account server
                        if ($userObj->can('access-jsc-regulation') && !$userObj->application->appMtWallet) {
                            $walletGroup = MtGroup::query()
                                ->where('account_type', 'wallet')
                                ->where('trading_server_id', $mtGroup->trading_server_id)
                                ->with([
                                    'tradingPlatform:id,name',
                                    'mtAccount:id,login',
                                ])
                                ->first();

                            // if wallet group exists, create wallet account
                            if ($walletGroup) {
                                $wallet_account = MtAccount::createUserMtAccount($userObj, $walletGroup, mt_login: $login);
                                $wallet_account = json_decode((string) $wallet_account, true);
                                if ($wallet_account['status'] == 'success') {
                                    $walletLogin = $wallet_account['data']['login'];

                                    // add a new account
                                    MtAccount::insertNewMtAccount('wallet', [
                                        'login' => $walletLogin,
                                        'application_id' => $userObj->application_id,
                                        'mt_group_id' => $walletGroup->id,
                                        'send_reports' => $receive_mt_confirmation,
                                    ]);
                                }
                            }
                        } elseif ($appData && (!array_key_exists('wallet_currency', $appData) || blank($appData['wallet_currency']))
                            && !$userObj->application->appMtWallet
                            && !$userObj->application->mainAppWallet) {
                            AppWallet::query()->updateOrCreate([
                                'application_id' => $application->id,
                            ], [
                                'currency_id' => Currency::query()->where('code', 'USD')->value('id'),
                                'balance' => '00.00',
                            ]);
                        }

                        Order::query()->create([
                            'user_id' => $userObj->id,
                            'application_id' => $application->id,
                            'role_id' => $userObj->role_id,
                            'ip_address' => ip_address(),
                            'order_type_id' => OrderType::query()->where('key', 'open_a_real_account')->value('id'),
                            'status' => Order::STATUS_APPROVED,
                            'mt_account_id' => $newRealAccount->id,
                            'executed_by' => $userObj->id,
                        ]);
                    }
                }
            } catch (Throwable $e) {
                report_error([
                    'user_id' => $userObj?->id,
                    'application_id' => $userObj?->application_id,
                    'table_name' => 'register real_account catch creation',
                    'request' => json_encode($appData),
                    'error' => $e->getMessage() ?? null,
                    'line' => __LINE__,
                    'url' => request()->url() ?? null,
                    'ip_address' => ip_address() ?? null,
                ]);
            }
        }

        // try to open a demo account
        if ($appType == 'demo' || $hasDefaultDemo) {
            try {
                $mt_account_type = 'demo';
                $mtGroupId = ($hasDefaultDemo
                    ? MtGroup::query()
                        ->where([
                            'default_on_register' => 1,
                            'account_type' => $mt_account_type,
                            'affiliate_website_id' => $affiliateWebsiteId,
                        ])
                        ->active()
                        ->value('id')
                    : $appData['group']) ?? null;

                if ($mtGroupId) {
                    $groupDetails = MtGroup::query()->where('id', $mtGroupId)->withAggregate('tradingPlatform', 'name')->first();
                    if ($groupDetails) {
                        $mtGroupName = $groupDetails->name;
                        $platformName = $groupDetails->trading_platform_name;

                        $leverage = $groupDetails->default_leverage ?? MtGroup::DEFAULT_LEVERAGE;
                        $balance = ($appData['balance'] ?? $groupDetails['default_balance']) ?? 100;

                        if ($appData && array_key_exists('leverage', $appData) && $appData['leverage'] != null) {
                            $leverage = $appData['leverage'];
                        }

                        $invPassword = random_password();
                        $phonePassword = random_password();

                        switch ($platformName) {
                            case 'mt4':
                                $metatrader = new MetaTrader4();

                                break;
                            case 'mt5':
                                $metatrader = new MetaTrader5();

                                break;
                        }

                        $demoAccDetails = [
                            'application_id' => $application->id,
                            'name' => $userObj->getEnglishUserName(),
                            'phone' => $userObj->getUserPhone(),
                            'country' => $userObj->getUserCountry(),
                            'email' => $userObj->email,
                            'ip_address' => ip_address(),
                            'remote_address' => $_SERVER['REMOTE_ADDR'],
                            'group' => $mtGroupName,
                            'metatrader_password' => $userPassword,
                            'phone_password' => $phonePassword,
                            'investor_password' => $invPassword,
                            'leverage' => $leverage,
                            'deposit_amount' => $balance,
                            'lead_source' => $request->getHost(),
                            'send_reports' => $receive_mt_confirmation,
                            'status' => '',
                            'agent' => '',
                            'language' => '',
                            'address' => $userObj->getUserAddress() ?? '',
                            'city' => $userObj->getUserCity() ?? '',
                            'state' => '',
                            'zip' => '',
                            'company' => '',
                            'comment' => '',
                        ];

                        $demoAcc = $metatrader->createDemoAccount($demoAccDetails, $groupDetails);
                        $demoAcc = json_decode((string) $demoAcc, true);
                        if ($demoAcc['status'] == 'success') {
                            $demoLogin = $demoAcc['data']['Login'];

                            // add a new account
                            $newDemoAccount = MtAccount::insertNewMtAccount($mt_account_type, [
                                'login' => $demoLogin,
                                'application_id' => $application->id,
                                'mt_group_id' => $groupDetails->id,
                                'send_reports' => $receive_mt_confirmation,
                            ]);

                            Order::query()->create([
                                'user_id' => $userObj->id,
                                'application_id' => $application->id,
                                'role_id' => $userObj->role_id,
                                'ip_address' => ip_address(),
                                'order_type_id' => OrderType::query()->where('key', 'open_a_demo_account')->value('id'),
                                'status' => Order::STATUS_APPROVED,
                                'mt_account_id' => $newDemoAccount->id,
                                'executed_by' => $userObj->id,
                            ]);
                        } else {
                            report_error([
                                'user_id' => $userObj?->id,
                                'application_id' => $userObj?->application_id,
                                'table_name' => 'register demo_account fail creation',
                                'request' => json_encode($appData),
                                'error' => $demoAcc['message'] ?? null,
                                'line' => __LINE__,
                                'url' => request()->url() ?? null,
                                'ip_address' => ip_address() ?? null,
                            ]);
                        }
                    }
                }
            } catch (Throwable $e) {
                report_error([
                    'user_id' => $userObj?->id,
                    'application_id' => $userObj?->application_id,
                    'table_name' => 'register demo_account catch creation',
                    'request' => json_encode($appData),
                    'error' => $e->getMessage() ?? null,
                    'line' => __LINE__,
                    'url' => request()->url() ?? null,
                    'ip_address' => ip_address() ?? null,
                ]);
            }
        }

        // add user subscription and theme
        $subscriptions = [];
        if (array_key_exists('receive_email_and_sms', $appData) && !is_null($appData['receive_email_and_sms'])) {
            $subscriptions['receive_email_and_sms'] = array_map(function ($key) {
                return $key;
            }, UserPreference::SubscriptionKeys);
        }
        $subscriptions['theme'] = $appData['theme'] ?? 'dark';
        resolve(UserPreferenceRepositoryInterface::class)->updateOrCreateByUser(
            user: $userObj,
            data: $subscriptions
        );

        // check if $appData has verifications
        if (!empty($appData['verifications'])) {
            $verificationsData = [];

            foreach ($appData['verifications'] as $verificationType) {
                $verificationsData = array_merge($verificationsData, match ($verificationType) {
                    'sms' => ['phone_verified_at' => now()],
                    'email' => ['email_verified_at' => now()],
                    default => [],
                });
            }

            if (!empty($verificationsData)) {
                UserVerification::query()->updateOrCreate(
                    ['user_id' => $userObj->id],
                    $verificationsData
                );
            }

            if (in_array('sms', $appData['verifications'])) {
                UserPhoneVerified::dispatch($userObj);
            }
        }

        // assign the acquisition and retention if referral value exists
        LeadsAssignHelper::assignAcquisitionAndRetention(
            $referralValue,
            $appData,
            $userObj
        );

        // add user mobile device
        $deviceToken = $request->header('x-device-id');
        $deviceType = $request->header('x-device-type');
        if ($deviceToken && $deviceType) {
            $userObj->mobileDevices()->updateOrCreate([
                'device_token' => $deviceToken,
            ], [
                'device_type' => $deviceType,
            ]);
        }

        // register the AE users
        IngotAeRegistration::createNewRegistration($application);

        // Adjust integration
        UserRegistered::dispatch($userObj);

        // handle document upload and idwsie
        if (isset($appData['back_id']) || isset($appData['front_id'])) {
            if (isset($appData['front_id'])) {
                $frontIdPath = $application->storeFile($appData['front_id'], 'storage/temp-user-documents');
                $name_front_id = $appData['front_id']->getClientOriginalName() ?? 'front_id';

                TemporaryUserDocument::query()->updateOrCreate([
                    'documentable_id' => $userObj->id,
                    'documentable_type' => User::class,
                    'type' => 'id_card_1',
                ], [
                    'path' => $frontIdPath,
                    'name' => $name_front_id,
                ]);
            }

            if (isset($appData['back_id'])) {
                $backIdPath = $application->storeFile($appData['back_id'], 'storage/temp-user-documents');
                $name_back_id = $appData['back_id']->getClientOriginalName() ?? 'back_id';

                TemporaryUserDocument::query()->updateOrCreate([
                    'documentable_id' => $userObj->id,
                    'documentable_type' => User::class,
                    'type' => 'id_card_2',
                ], [
                    'path' => $backIdPath,
                    'name' => $name_back_id,
                ]);
            }

            dispatch(new IdwiseUploadTemporaryUserDocumentJob($userObj));
        }

        // if there is an ib offer checked in the appData, Expo event onboarding business process
        if (isset($appData['ib_offer'])) {
            $legalForms = AccountForm::getLegalForms(keys: ['expo-ib-offer']);

            if (!empty($legalForms)) {
                $fileName = $legalForms['expo-ib-offer'];

                $newFileName = $userObj->application_id . '_' . $fileName;
                Storage::copy('/storage/account-forms/' . $fileName, 'storage/ib-offers/' . $newFileName);

                IbOffer::query()->create([
                    'application_id' => $userObj->application_id,
                    'offer_document' => $newFileName,
                ]);
            }

            // Update profile strength for the profile_information
            self::updateApplicationStrength('profile_information->' . $userObj->id, $userObj);
            // Update profile strength for the documents
            self::updateApplicationStrength('documents->' . $userObj->id, $userObj);

            // create an approved order application_verification
            $applicationVerificationOrderTypeId = OrderType::query()->where('key', 'application_verification')->value('id');
            $checkIfHasAppVerificationOrder = Order::query()
                ->where('application_id', $userObj->application_id)
                ->where('order_type_id', $applicationVerificationOrderTypeId)
                ->where('status', Order::STATUS_PENDING)
                ->first();

            if ($checkIfHasAppVerificationOrder) {
                $checkIfHasAppVerificationOrder->status = Order::STATUS_APPROVED;
                $checkIfHasAppVerificationOrder->save();

                // set approved to 1 after application verification order approval
                $application->approved = '1';
                $application->save();
            }

            // Update profile strength for the terms_and_conditions
            self::updateApplicationStrength('terms_and_conditions', $userObj);

            // Update profile strength for the ib offer
            self::updateApplicationStrength('ib_offer', $userObj);

            // disabled withdrawal restriction
            $disableApplicationFeatureTypeId = DisableApplicationFeatureType::query()
                ->where('key', 'disable_withdraw')->value('id');

            DisableApplicationFeature::query()->create([
                'application_id' => $userObj->application_id,
                'app_feature_type_id' => $disableApplicationFeatureTypeId,
                'comment' => 'Auto disable onboarding ib offer from Expo',
                'active' => true,
                'executed_by' => $userObj->id,
            ]);

            // let user auto confirm the terms to not display the modal
            UserTermConfirmation::query()->create([
                'user_id' => $userObj->id,
                'ip_address' => ip_address(),
            ]);
        }

        try {
            // send a notification to employee
            MailHelper::sendAppRegistrationNotification($userObj);

            // we are sending the welcome email with legal documents only if the client has first and last name and agree the legal documents in the first step
            // get legal files and sign it
            $hasFullName = array_key_exists('first_name', $appData) && !empty($appData['first_name'])
                && array_key_exists('last_name', $appData) && !empty($appData['last_name']);
            // clients has step 2, all account types except registered from Expo
            // Registered from Expo has ib_offer in the appData
            $hasIbOfferSigned = isset($appData['ib_offer']);

            // send welcoming demo to attach the mt login details
            if ($hasFullName && ($hasIbOfferSigned || $appType == 'demo')) {
                // if demo
                if ($appType == 'demo' && isset($demoAcc) && array_key_exists('status', $demoAcc) && $demoAcc['status'] == 'success') {
                    dispatch(
                        new MailingJob(
                            to: $userObj->email,
                            mailer: new RegisterWelcomeDemo($userObj, $demoLogin, $userPassword, $invPassword, $platformName, $mtGroupName, $locale),
                            bcc: 'info@ingotbrokers.com',
                        )
                    );
                } else {
                    dispatch(new RegisterWithLegalDocumentsJob(
                        userObj: $userObj,
                        mailer: new RegisterWelcome($userObj, $userPassword, $attachPassword, $locale),
                        appType: $appType
                    ))->onQueue(config('queue.queues_names.web.notify'));
                }
            }
        } catch (Throwable $e) {
        }

        return $userObj;
    }

    public static function activeAppIds()
    {
        return self::userApplications()->active()->pluck('id')->toArray();
    }

    public static function appIds()
    {
        return self::userApplications()->pluck('id')->toArray();
    }

    public static function geActiveClientApplications()
    {
        return self::getAllActiveApplications()->whereIn('roles.name', Role::$client_roles);
    }

    public static function getActiveAccountManagersArray()
    {
        return self::getAllAccountManagerApplications()
            ->orderBy('full_name', 'ASC')
            ->isCloserOrFollower()
            ->pluck('full_name', 'application_id')
            ->toArray();
    }

    public static function getAllAccountManagerApplications($roles = null)
    {
        $roles ??= array_merge(
            Role::$account_manager_roles,
            Role::$customer_services
        );

        return self::getAllApplications()
            ->whereIn('roles.name', $roles);
    }

    public static function getAllApplications()
    {
        return self::userApplications()
            ->select([
                'applications.id as application_id',
                'users.id as user_id',
                'users.first_name',
                'users.last_name',
                'users.role_id',
                'roles.display_name',
                'roles.name as role_name',
                DB::raw('CONCAT(first_name," ",last_name) as full_name'),
            ])
            ->join('users', 'users.application_id', '=', 'applications.id')
            ->join('roles', 'roles.id', '=', 'users.role_id');
    }

    public static function getAllActiveApplications()
    {
        return self::getAllApplications()->active();
    }

    public static function getAllUsers($id = null)
    {
        $apps = self::userApplications()
            ->select([
                'applications.id as application_id',
                'users.id as user_id',
                'users.first_name',
                'users.last_name',
                'users.role_id',
            ])
            ->join('users', 'users.application_id', '=', 'applications.id');

        if ($id) {
            $apps->where('application_id', $id);
        }

        return $apps;
    }

    public static function isMyApplication($applicationId)
    {
        return self::userApplications()->where('applications.id', $applicationId)->exists();
    }

    public static function getDoNotContactApplicationIds(): array
    {
        return Cache::remember('dnc_application_ids', now()->addDays(3), function () {
            $dncOption = OpportunityOption::query()
                ->where('name', OpportunityOption::DO_NOT_CONTACT)
                ->first();

            if (!$dncOption) {
                return [];
            }

            return AppOpportunityOption::query()
                ->where('opportunity_option_id', $dncOption->id)
                ->pluck('application_id')
                ->toArray();
        });
    }

    public function isDoNotContact(): bool
    {
        return in_array($this->id, self::getDoNotContactApplicationIds());
    }

    public static function clearDoNotContactCache(): void
    {
        Cache::forget('dnc_application_ids');
    }

    public static function getBasedRoleApplicationsObj($user = null)
    {
        return self::userApplications($user);
    }

    public static function getRelationAccounts($parent_id)
    {
        $clientIds = $agentIds = [];

        // get individual users
        $clientIds = self::getAllChildClientAppIds($parent_id);
        // get clients who refer a clients
        $agentIds = self::getAllChildReferralAppIds($parent_id);

        $relations = array_merge($clientIds, $agentIds);

        foreach ($agentIds as $agentId) {
            $relations = array_merge($relations, self::getRelationAccounts($agentId));
        }

        return array_unique($relations);
    }

    public static function applicationMapData()
    {
        $today = Carbon::today()->toDateString();
        $fromMonth = Carbon::now()->startOfMonth()->toDateString();
        $toMonth = Carbon::now()->endOfMonth()->toDateString();

        $activeUsers = self::userApplications()
            ->active()
            ->join('users', 'users.application_id', '=', 'applications.id')
            ->join('app_types', 'applications.app_type_id', '=', 'app_types.id')
            ->join('countries', 'users.country_id', '=', 'countries.id');

        $mapStatistics = (clone $activeUsers)->selectRaw("
            SUM(CASE WHEN app_types.name = 'individual' THEN 1 ELSE 0 END) AS total_individual_all,
            SUM(CASE WHEN app_types.name = 'agent' THEN 1 ELSE 0 END) AS total_partner_all,
            SUM(CASE WHEN app_types.name = 'corporate' THEN 1 ELSE 0 END) AS total_corporate_all,
            SUM(CASE WHEN app_types.name = 'demo' THEN 1 ELSE 0 END) AS total_demo_all,
            SUM(CASE WHEN app_types.name = 'individual' AND DATE(applications.created_at) BETWEEN ? AND ? THEN 1 ELSE 0 END) AS total_individual_monthly,
            SUM(CASE WHEN app_types.name = 'agent' AND DATE(applications.created_at) BETWEEN ? AND ? THEN 1 ELSE 0 END) AS total_partner_monthly,
            SUM(CASE WHEN app_types.name = 'corporate' AND DATE(applications.created_at) BETWEEN ? AND ? THEN 1 ELSE 0 END) AS total_corporate_monthly,
            SUM(CASE WHEN app_types.name = 'demo' AND DATE(applications.created_at) BETWEEN ? AND ? THEN 1 ELSE 0 END) AS total_demo_monthly,
            SUM(CASE WHEN app_types.name = 'individual' AND DATE(applications.created_at) = ? THEN 1 ELSE 0 END) AS total_individual_daily,
            SUM(CASE WHEN app_types.name = 'agent' AND DATE(applications.created_at) = ? THEN 1 ELSE 0 END) AS total_partner_daily,
            SUM(CASE WHEN app_types.name = 'corporate' AND DATE(applications.created_at) = ? THEN 1 ELSE 0 END) AS total_corporate_daily,
            SUM(CASE WHEN app_types.name = 'demo' AND DATE(applications.created_at) = ? THEN 1 ELSE 0 END) AS total_demo_daily
        ", [
            $fromMonth, $toMonth, // Monthly individual
            $fromMonth, $toMonth, // Monthly agent
            $fromMonth, $toMonth, // Monthly corporate
            $fromMonth, $toMonth, // Monthly demo
            $today, $today, $today, $today // Daily stats
        ])
            ->first()
            ->toArray();

        // Get restricted countries (countries with null or empty websites column)
        $restrictedCountries = DB::table('countries')
            ->where(function ($query) {
                $query->whereNull('websites')
                    ->orWhereRaw('JSON_LENGTH(websites) = 0');
            })
            ->pluck('country_code')
            ->toArray();

        $countryUsers = $activeUsers
            ->selectRaw('COUNT(users.id) AS users_count, country_id, countries.country_code')
            ->whereNotNull('country_id')
            ->whereNotIn('countries.country_code', $restrictedCountries)
            ->groupBy('country_id', 'countries.country_code')
            ->get();

        $mapData = $countryUsers->pluck('users_count', 'country_code')->toJson(JSON_FORCE_OBJECT);

        return [
            'map_statistics' => $mapStatistics,
            'map_data' => $mapData,
            'restricted_countries' => $restrictedCountries,
        ];
    }

    // for a traders
    private static function getAllChildClientAppIds($parent_id)
    {
        return AppRelation::query()->whereHas('childApplication', function ($a) {
            $a->whereHas('user.role', function ($u) {
                $u->whereIn('name', ['client']);
            });
        })->where(function ($r) use ($parent_id) {
            $r->where('parent_app_id', $parent_id)
                ->orWhere('closer_app_id', $parent_id)
                ->orWhere('follower_app_id', $parent_id);
        })->pluck('child_app_id')->unique()->toArray();
    }

    // for applications who has a children's
    private static function getAllChildReferralAppIds($parent_id)
    {
        return AppRelation::query()->whereHas('childApplication', function ($a) {
            $a->whereHas('user.role', function ($u) {
                $u->whereIn('name', array_merge(Role::$agent_roles, Role::$referral_roles, Role::$account_manager_roles));
            });
        })->where(function ($r) use ($parent_id) {
            $r->where('parent_app_id', $parent_id)
                ->orWhere('closer_app_id', $parent_id)
                ->orWhere('follower_app_id', $parent_id);
        })->pluck('child_app_id')->unique()->toArray();
    }

    public function viewers()
    {
        return $this->morphMany(PageView::class, 'viewable');
    }

    public function lastViewer()
    {
        return $this->morphOne(PageView::class, 'viewable')->latestOfMany();
    }

    public function stopOutEvent()
    {
        return $this->hasOne(InternalEvent::class)->where('event_name', InternalEvent::STOP_OUT_EVENT);
    }

    public function subscribeGlobalRamadanCampaign()
    {
        return $this->hasOne(InternalEvent::class)->where('event_name', InternalEvent::SUBSCRIBE_GLOBAL_RAMADAN_CAMPAIGN_2026);
    }

    public function internalEvents(): HasMany
    {
        return $this->hasMany(InternalEvent::class);
    }

    public function targets()
    {
        return $this->hasOne(SalesTarget::class);
    }

    public function conversAccount()
    {
        return $this->hasOne(ConversAccount::class);
    }

    public function applicationUtmData()
    {
        return $this->hasOne(ApplicationUtmData::class);
    }

    public function firstDeposit()
    {
        return $this->hasOne(Transaction::class)
            ->whereHas('transactionType', function ($t) {
                $t->keys(['deposit', 'deposit_correction']);
            })
            ->where('status', Transaction::STATUS_APPROVED)
            ->orderBy('created_at', 'asc');
    }

    public function approvedDepositsAndWithdrawals()
    {
        return $this->hasMany(Transaction::class)
            ->whereHas('transactionType', function ($t) {
                $t->keys(['deposit', 'deposit_correction']);
            })
            ->where('status', Transaction::STATUS_APPROVED)
            ->orderBy('created_at', 'asc');
    }

    public function approvedDeposits()
    {
        return $this->hasMany(Transaction::class)
            ->whereHas('transactionType', function ($t) {
                $t->keys(['deposit', 'deposit_correction']);
            })
            ->where('status', Transaction::STATUS_APPROVED)
            ->orderBy('created_at');
    }

    public function latestApprovedDeposit()
    {
        return $this->hasOne(Transaction::class)
            ->whereHas('transactionType', function ($t) {
                $t->keys(['deposit', 'deposit_correction']);
            })
            ->where('status', Transaction::STATUS_APPROVED)
            ->latest();
    }

    public function latestDeposit()
    {
        return $this->hasOne(Transaction::class)
            ->whereHas('transactionType', function ($t) {
                $t->keys(['deposit', 'deposit_correction']);
            })
            ->latest();
    }

    public function latestApprovedWithdrawal()
    {
        return $this->hasOne(Transaction::class)
            ->whereHas('transactionType', function ($t) {
                $t->keys(['withdrawal', 'withdrawal_correction']);
            })
            ->where('status', Transaction::STATUS_APPROVED)
            ->latest();
    }

    public function latestWithdrawal()
    {
        return $this->hasOne(Transaction::class)
            ->whereHas('transactionType', function ($t) {
                $t->keys(['withdrawal', 'withdrawal_correction']);
            })
            ->latest();
    }

    public function oldestApprovedDeposit()
    {
        return $this->hasOne(Transaction::class)
            ->whereHas('transactionType', function ($t) {
                $t->keys(['deposit', 'deposit_correction']);
            })
            ->where('status', Transaction::STATUS_APPROVED)
            ->oldestOfMany();
    }

    public function hasMtDeposits()
    {
        try {
            $mt_accounts = MtAccount::getMtRealAccountsPlatformBased();

            foreach ($mt_accounts as $platform => $logins) {
                $count = match ($platform) {
                    'mt4' => DB::connection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
                        ->table('mt4_trades as trade')
                        ->whereIn('trade.login', $logins)
                        ->where('trade.action', '6')
                        ->count(),
                    'mt5' => DB::connection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
                        ->table('mt5_deals as deal')
                        ->whereIn('deal.login', $logins)
                        ->where('deal.action', '2')
                        ->count()
                };

                if ($count) {
                    return true;
                }
            }
        } catch (Throwable $e) {
            return false;
        }
    }

    public function appIdentifierId()
    {
        return 'INGOT-' . $this->id;
    }

    public function transactionNumber($type)
    {
        return $this->hasOne(Transaction::class)
            ->whereHas('transactionType', function ($t) use ($type) {
                if (is_array($type)) {
                    $t->keys($type);
                } else {
                    $t->key($type);
                }
            })
            ->where('status', Transaction::STATUS_APPROVED)
            ->count();
    }

    public function totalTransactions($key)
    {
        return $this->hasOne(Transaction::class)
            ->whereHas('transactionType', function ($t) use ($key) {
                $t->keys((array) $key);
            })
            ->where('status', Transaction::STATUS_APPROVED)
            ->sum('usd_amount');
    }

    public function totalWithdrawalsPerGateway()
    {
        $withdraw = TransactionType::query()->whereIn('key', ['withdrawal', 'withdrawal_correction'])->pluck('id')->toArray();

        return $this->approvedTransactions()
            ->whereIn('transaction_type_id', $withdraw)
            ->whereHas('paymentGateway')
            ->with('paymentGateway')
            ->get()->groupBy(function ($transaction) {
                return $transaction->paymentGateway->name;
            })
            ->map(function ($transactions) {
                return $transactions->sum('usd_amount');
            })
            ->toArray();
    }

    public function totalDepositsPerGateway()
    {
        $deposits = TransactionType::query()->whereIn('key', ['deposit', 'deposit_correction'])->pluck('id')->toArray();

        return $this->approvedTransactions()
            ->whereIn('transaction_type_id', $deposits)
            ->whereHas('paymentGateway')
            ->with('paymentGateway')
            ->get()->groupBy(function ($transaction) {
                return $transaction->paymentGateway->name;
            })->map(function ($transactions) {
                return $transactions->sum('usd_amount');
            })
            ->toArray();
    }

    public function approvedTransactions(): HasMany
    {
        return $this->hasMany(Transaction::class)->where('status', Transaction::STATUS_APPROVED);
    }

    public function userPromotions(): HasMany
    {
        return $this->hasMany(UserPromotion::class);
    }

    public function managedTransactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'account_manager_id')->where('status', Transaction::STATUS_APPROVED);
    }

    public function relationLogCount()
    {
        return $this->hasOne(AppRelationLog::class, 'child_app_id');
    }

    public function getTotalDepositAttribute()
    {
        return $this->totalTransactions([
            'deposit',
            'deposit_correction',
        ]);
    }

    public function getTotalWithdrawalAttribute()
    {
        return $this->totalTransactions([
            'withdrawal',
            'withdrawal_correction',
        ]);
    }

    public function ingotBitcoinAddress()
    {
        return $this->hasOne(AppPaymentGateway::class)->whereHas('paymentGateway', function ($pg) {
            $pg->where('slug', 'ingot-bitcoin');
        });
    }

    // this will retrieve the payment methods that have approved deposit from the client
    // if the payment not allow to withdraw, bank transfer will appear
    public function withdrawPaymentMethodIds()
    {
        // get payment methods that the client make an approved deposit
        $sourceIds = $this->transaction()
            ->whereHas('transactionType', function ($t) {
                $t->keys(['deposit']);
            })
            ->where('status', Transaction::STATUS_APPROVED)
            ->withAggregate('paymentGateway', 'alternative_payment_gateway_id')
            ->with(['paymentGateway'])
            ->get()
            ->map(function ($source) {
                if ($source->payment_gateway_alternative_payment_gateway_id) {
                    return $source->payment_gateway_alternative_payment_gateway_id;
                }

                return $source->paymentGateway->id;
            })->toArray();

        $defaultGateway = 'wire-transfer';
        if (auth()->user()?->can('access-jsc-regulation')) {
            $defaultGateway .= '-jo';
        }

        $creditCardPaymentIds = PaymentGateway::query()->whereIn('slug', PaymentGateway::$credit_cards)->pluck('id')->toArray();
        $depositedCreditCardIds = array_intersect($sourceIds, $creditCardPaymentIds);

        // remove credit card from withdrawal options
        if (count($depositedCreditCardIds) > 0) {
            $sourceIds = array_values(array_diff($sourceIds, $depositedCreditCardIds));
        }

        $defaultGatewayId = PaymentGateway::query()->where('slug', $defaultGateway)->pluck('id')->toArray();
        $sourceIds = array_merge($sourceIds, $defaultGatewayId);

        $alternative_payment_ids = PaymentGatewayException::query()
            ->where('country_id', auth()->user()?->country_id)
            ->pluck('alternative_payment_id')
            ->toArray();

        $withdraw_with_no_deposit = PaymentGateway::query()
            ->whereJsonContains('websites', (string) auth()->user()?->application->affiliate_website_id)
            ->where(function ($query) {
                $query->whereJsonContains('countries_withdraw', (string) auth()->user()?->country_id)
                    ->orWhereJsonContains('countries_withdraw', ['all']);
            })
            ->where('withdraw_with_no_deposit', true)->pluck('id')->toArray();

        $sourceIds = array_merge($sourceIds, $withdraw_with_no_deposit, $alternative_payment_ids);

        return array_filter(array_unique($sourceIds));
    }

    public function hasReminder()
    {
        return $this
        ->hasOne(ContactReminder::class, 'recipient_application_id')
        ->where([
            ['contact_time', '>=', date('Y-m-d H:i', strtotime('now'))],
            ['model', 'Application'],
        ]);
    }

    public function pendingOffers()
    {
        return $this->hasMany(AppOffer::class)
            ->where('application_id', $this->id)
            ->where('status', AppOffer::STATUS_PENDING);
    }

    public function offerScenarios()
    {
        return $this->belongsToMany(OfferScenario::class);
    }

    public function commissionTransactions(): HasMany
    {
        return $this->hasMany(CommissionTransaction::class, 'agent_app_id');
    }

    public function referralLinksConfig()
    {
        return $this->hasOne(ReferralLinksConfig::class);
    }

    public function cellxpertApplication()
    {
        return $this->hasOne(CellxpertApplication::class);
    }

    public function mtAccountLimit()
    {
        return $this->hasOne(ApplicationMtAccountLimit::class);
    }

    public function mtGroupShareds()
    {
        return $this->hasMany(MtGroupShared::class);
    }

    public function appParentRelations()
    {
        return $this->hasMany(AppParentRelation::class, 'parent_app_id');
    }

    public function getPivotTableName(): string
    {
        return 'app_relations';
    }

    public function getParentKeyName(): string
    {
        return 'parent_app_id';
    }

    public function getChildKeyName(): string
    {
        return 'child_app_id';
    }

    public function getLocalKeyName(): string
    {
        return 'id';
    }

    public function manafApplication(): BelongsTo
    {
        return $this->belongsTo(ManafApplication::class, 'id', 'application_id');
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'model');
    }

    public function flagType()
    {
        return $this->morphMany(FlagType::class, 'model')->hasAccess();
    }

    public function lastFlagType()
    {
        return $this->morphOne(FlagType::class, 'model')->hasAccess()->latest();
    }

    public function latestFlag()
    {
        return $this->morphOne(FlagType::class, 'model')->latestOfMany();
    }

    public function timeline()
    {
        $count = 1;
        $timeline = [];
        $clients_calls = $this->mainUser?->clientCalls()?->with('agent')->get()->toArray();

        foreach (($clients_calls ?? []) as $call) {
            $date = Carbon::parse($call['created_at']);

            $timeline[$count]['created_at'] = $date->diffForHumans();
            $timeline[$count]['created_date'] = $date->format('Y-m-d H:i:s');
            $timeline[$count]['source'] = 'call_history';
            $timeline[$count]['action_type'] = null;
            $timeline[$count]['comment'] = null;
            $timeline[$count]['attachment'] = null;
            $timeline[$count]['duration'] = $call['duration'];
            $timeline[$count]['created_by'] = $call['agent'] ? $call['agent']['first_name'] . ' ' . $call['agent']['last_name'] : null;
            $timeline[$count]['direction'] = $call['direction'];
            $timeline[$count]['status'] = $call['status'];
            $count++;
        }

        $comments = $this->morphMany(Comment::class, 'model')->with('commenter', 'commentLog')->get()->toArray();
        foreach ($comments as $comment) {
            $date = Carbon::parse($comment['created_at']);
            $timeline[$count]['id'] = $comment['id'];
            $timeline[$count]['created_at'] = $date->diffForHumans();
            $timeline[$count]['created_date'] = $date->format('Y-m-d H:i:s');

            $timeline[$count]['action_type'] = $comment['action_type'];
            $timeline[$count]['source'] = 'comment';
            $timeline[$count]['comment'] = $comment['comment'];
            $timeline[$count]['admin_user_id'] = $comment['admin_user_id'];
            $timeline[$count]['attachment'] = $comment['attachment'];
            $timeline[$count]['duration'] = null;
            $timeline[$count]['direction'] = null;
            $timeline[$count]['created_by'] = $comment['commenter'] ? $comment['commenter']['first_name'] . ' ' . $comment['commenter']['last_name'] : null;
            $timeline[$count]['comment_log'] = $comment['comment_log'];
            $timeline[$count]['status'] = null;
            $count++;
        }

        return collect($timeline)->sortBy('created_date')->reverse()->all();
    }

    public function lastComment()
    {
        return $this->morphOne(Comment::class, 'model')->latest('id');
    }

    public function activeIbCode($platform)
    {
        return $this->hasOne(IbCode::class)->where('status', 1)->where('trading_platform_id', $platform);
    }

    public function appRelation()
    {
        return $this->hasOne(AppRelation::class, 'child_app_id');
    }

    public function followDealAppRelation()
    {
        return $this->hasOne(AppRelation::class, 'follower_app_id');
    }

    public function closeDealAppRelation()
    {
        return $this->hasOne(AppRelation::class, 'closer_app_id');
    }

    public function parentDealAppRelation()
    {
        return $this->hasOne(AppRelation::class, 'parent_app_id');
    }

    public function directManager()
    {
        return $this->hasOne(AppRelation::class, 'child_app_id');
    }

    public function childAppsRelations()
    {
        return $this->hasMany(AppRelation::class, 'parent_app_id');
    }

    public function appRelationLogs()
    {
        return $this->hasMany(AppRelationLog::class, 'child_app_id');
    }

    public function latestAppRelationLog()
    {
        return $this->hasOne(AppRelationLog::class, 'child_app_id')->latestOfMany();
    }

    public function appOffers()
    {
        return $this->hasMany(AppOffer::class);
    }

    public function clientAppOffers()
    {
        return $this->hasMany(AppOffer::class)
            ->whereNotIn('status', [AppOffer::STATUS_DEACTIVATED, AppOffer::STATUS_INCOMPLETE])
            ->latest('id');
    }

    public function appOpportunityOption()
    {
        return $this->hasOne(AppOpportunityOption::class);
    }

    public function affiliateLinkKeyword()
    {
        return $this->hasOne(AffiliateLinkKeyword::class);
    }

    public function affiliateLinkKeywords()
    {
        return $this->hasMany(AffiliateLinkKeyword::class);
    }

    public function mtAgentRestriction()
    {
        return $this->hasOne(MtAgentRestriction::class);
    }

    public function contactReminderOwners()
    {
        return $this->hasMany(ContactReminder::class, 'admin_application_id');
    }

    public function contactReminderRecipients()
    {
        return $this->hasMany(ContactReminder::class, 'recipient_application_id');
    }

    public function appType()
    {
        return $this->belongsTo(AppType::class);
    }

    public function userEligibilityTrial()
    {
        return $this->hasOne(UserEligibilityTrial::class);
    }

    public function trackAffiliateLinks()
    {
        return $this->hasMany(TrackAffiliateLink::class);
    }

    public function errorLogs()
    {
        return $this->hasMany(ErrorLog::class);
    }

    public function watchListApplications()
    {
        return $this->hasMany(WatchListApplication::class);
    }

    public function referral()
    {
        return $this->belongsTo(Referral::class);
    }

    public function affiliateWebsite()
    {
        return $this->belongsTo(AffiliateWebsite::class);
    }

    public function userEligibility()
    {
        return $this->hasMany(UserEligibility::class);
    }

    public function lastUserEligibilityAnswer()
    {
        return $this->hasOne(UserEligibility::class)->latest('id');
    }

    public function company()
    {
        return $this->hasOne(Company::class);
    }

    public function exchanger()
    {
        return $this->hasOne(Exchanger::class);
    }

    public function appPaymentBank()
    {
        return $this->hasMany(AppPaymentBank::class);
    }

    public function appPaymentGateway()
    {
        return $this->hasMany(AppPaymentGateway::class);
    }

    public function appPaymentBankOrder()
    {
        return $this->hasMany(Order::class)
            ->where('status', '0')
            ->where('order_type_id', OrderType::query()->where('key', 'update_financial_information')->value('id'))
            ->whereJsonContains('extra_data->table_name', (new AppPaymentBank())->getTable());
    }

    public function appWallet()
    {
        return $this->hasMany(AppWallet::class);
    }

    public function mainAppWallet()
    {
        return $this->hasOne(AppWallet::class)->oldestOfMany();
    }

    public function appMtWallet()
    {
        return $this->hasOne(MtAccount::class)
            ->activeAccount()
            ->whereHas('mtGroup', function ($g) {
                $g->where('account_type', 'wallet');
            });
    }

    public function appPaymentGatewayOrder()
    {
        return $this->hasMany(Order::class)
            ->where('status', '0')
            ->where('order_type_id', OrderType::query()->where('key', 'update_financial_information')->value('id'))
            ->whereJsonContains('extra_data->table_name', (new AppPaymentGateway())->getTable());
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function tickets(): HasManyThrough
    {
        return $this->hasManyThrough(Ticket::class, User::class);
    }

    public function mtRealAccounts()
    {
        return MTRealAccount::query()->whereIn('mt_account_id', $this->mtAccount->pluck('id'));
    }

    public function hasActiveIbOfferOrder()
    {
        return $this->whereHas('orders', function ($o) {
            $o->where('status', '<>', '-1')->where('application_id', $this->id)->whereHas('orderType', function ($u) {
                $u->where('key', 'complete_ib_offer');
            });
        })->exists();
    }

    public function hasPendingIbOffer($offer_id)
    {
        //  if application has ib offer
        return ($this->whereHas('ibOffer', function ($o) use ($offer_id) {
            $o->where('id', $offer_id)->where('application_id', $this->id);
        })->exists())
            &&
            // if there is a pending complete offer
            ($this->whereHas('orders', function ($o) use ($offer_id) {
                $o->where('application_id', $this->id)->whereHas('orderType', function ($t) {
                    $t->where('key', 'complete_ib_offer');
                })->whereJsonContains('extra_data', ['offer_id' => $offer_id])->where('status', '0');
            })->first());
    }

    public function transaction()
    {
        return $this->hasMany(Transaction::class);
    }

    public function user()
    {
        return $this->hasMany(User::class);
    }

    public function mainUser()
    {
        return $this->hasOne(User::class)->oldestOfMany();
    }

    public function ibOffer()
    {
        return $this->hasMany(IbOffer::class);
    }

    public function mtAccount()
    {
        return $this->hasMany(MtAccount::class);
    }

    public function agentMtAccount()
    {
        return $this->hasMany(MtAccount::class)->whereHas('mtGroup', function ($g) {
            $g->whereIn('account_type', MtGroup::AGENT_ACCOUNT_TYPES);
        });
    }

    public function trashedMtAccounts()
    {
        return $this->hasMany(MtAccount::class)->onlyTrashed();
    }

    public function profit()
    {
        return $this->mtAccount->sum(function ($mtAccount) {
            return $mtAccount->profit();
        });
    }

    public function tradedVolumes()
    {
        return $this->mtAccount->sum(function ($mtAccount) {
            return $mtAccount->tradedVolumes();
        });
    }

    public function lastTradedAt()
    {
        $dates = [];

        $this->loadMissing([
            'mtAccount.metaTraderRealAccount.lastMt4TradedTrade',
            'mtAccount.metaTraderRealAccount.lastMt5TradedDeal',
            'mtAccount.mtGroup'
        ]);

        $this->mtAccount->map(function ($mtAccount) use (&$dates) {
            if ($mtAccount->isMt4()) {
                $dates[] = $mtAccount->metaTraderRealAccount?->lastMt4TradedTrade?->close_time;
            } else {
                $dates[] = $mtAccount->metaTraderRealAccount?->lastMt5TradedDeal?->time;
            }
        });

        return !blank(array_filter($dates)) ? max(array_filter($dates)) : null;
    }

    public function mtGroups()
    {
        return $this->hasManyThrough(MtGroup::class, MtAccount::class);
    }

    public function realMtAccount()
    {
        return $this->hasMany(MtAccount::class)->whereHas('mtGroup', function ($g) {
            $g->whereIn('account_type', ['real']);
        })->activeAccount();
    }

    public function demoMtAccount()
    {
        return $this->hasMany(MtAccount::class)->whereHas('mtGroup', function ($g) {
            $g->whereIn('account_type', ['demo']);
        })->activeAccount();
    }

    public function firstRealMtAccount()
    {
        return $this->hasOne(MtAccount::class)->whereHas('mtGroup', function ($g) {
            $g->whereIn('account_type', ['real']);
        })->activeAccount()->oldestOfMany();
    }

    public function realWithWalletMtAccounts()
    {
        return $this->hasMany(MtAccount::class)->whereHas('mtGroup', function ($g) {
            $g->whereIn('account_type', ['agent', 'real', 'wallet', 'cash']);
        })->activeAccount();
    }

    public function refApplication()
    {
        return $this->belongsTo(Application::class, 'referral_value_id');
    }

    public function userLoginLog()
    {
        return $this->hasMany(UserLoginLog::class);
    }

    public function getLoginFrequency()
    {
        return $this->userLoginLog()->count();
    }

    public function latestLogin()
    {
        return $this->hasOne(UserLoginLog::class)->latestOfMany();
    }

    public function oldestLogin()
    {
        return $this->hasOne(UserLoginLog::class)->oldestOfMany();
    }

    public function appAvailableGroups()
    {
        return $this->hasMany(AppAvailableGroup::class);
    }

    public function appAvailableOffer()
    {
        return $this->hasOne(AppAvailableOffer::class);
    }

    public function temporaryData()
    {
        return $this->hasOne(TemporaryData::class);
    }

    public function archivedApplication()
    {
        return $this->hasOne(ArchivedApplication::class);
    }

    public function suspendedApplication()
    {
        return $this->hasOne(SuspendedApplication::class);
    }

    public function disabledApplication()
    {
        return $this->hasOne(DisabledApplication::class);
    }

    public function duplicatedApplication()
    {
        return $this->disabledApplication()->where(function ($d) {
            $d->where('comment', 'like', '%duplicate%');
            $d->orWhereHas('statusApplication', function ($q) {
                $q->where('comment', 'like', '%duplicate%');
            });
        });
    }

    public function applicationClassification()
    {
        return $this->hasOne(AppClassification::class);
    }

    public function archivedChats()
    {
        return $this->hasMany(UserArchivedChat::class);
    }

    public function enabledPromotions(): BelongsToMany
    {
        return $this->belongsToMany(
            Promotion::class,
            'application_promotion',
            'application_id',
            'promotion_id'
        )->withTimestamps();
    }

    public function applicationPromotion(): HasMany
    {
        return $this->hasMany(ApplicationPromotion::class);
    }

    public function getProfileStrengthPercentageAttribute()
    {
        $strength = $profile_value = 0;
        if ($this->profile_strength) {
            $strength_array = json_decode((string) $this->profile_strength, true);

            if (!empty($strength_array)) {
                foreach ($strength_array as $profile_form) {
                    if (is_array($profile_form)) {
                        $array_sum = 0;
                        foreach ($profile_form as $user_form) {
                            $array_sum += $user_form;
                        }
                        $profile_value += $array_sum / count($profile_form);
                    } else {
                        $profile_value += $profile_form;
                    }
                }

                if ($strength_array) {
                    $strength = round($profile_value / count($strength_array), 2) * 100;
                }
            }
        }

        return $strength;
    }

    public function getCommentAccountableManager()
    {
        $accountableManager = null;

        $this->loadMissing([
            'appRelation.followerApplication.mainUser',
            'appRelation.closerApplication.mainUser',
        ]);

        $appRelation = $this->appRelation;
        if ($appRelation) {
            if ($appRelation->followerApplication) {
                $accountableManager = $appRelation->followerApplication->mainUser;
            } elseif ($appRelation->closerApplication) {
                $accountableManager = $appRelation->closerApplication->mainUser;
            }
        }

        return $accountableManager;
    }

    public function getCommentUser()
    {
        return $this->user->first();
    }

    public function getLeadSource()
    {
        return $this->affiliateWebsite->name ?? AffiliateWebsite::getDefaultAffiliateWebsiteName();
    }

    public function getAppAccountManagerName()
    {
        if ($this->appRelation) {
            if ($this->appRelation->followerApplication) {
                $this->loadMissing('appRelation.followerApplication.mainUser');

                return $this->appRelation->followerApplication->mainUser->full_name;
            } elseif ($this->appRelation->closerApplication) {
                $this->loadMissing('appRelation.closerApplication.mainUser');

                return $this->appRelation->closerApplication->mainUser->full_name;
            }
        }

        return '-';
    }

    public function getAccountManager(): mixed
    {
        $this->loadMissing(['appRelation' => ['closerApplication.mainUser']]);

        return $this->appRelation?->closerApplication ?? null;
    }

    public function getAcquisitionManagerAppId()
    {
        return $this->appRelation?->closerApplication?->id;
    }

    public function getAppAcquisitionManagerName()
    {
        return $this->appRelation?->closerApplication?->mainUser?->full_name ?? null;
    }

    public function getRetentionManagerAppId()
    {
        return $this->appRelation?->followerApplication?->id;
    }

    public function getAppRetentionManagerName()
    {
        return $this->appRelation?->followerApplication?->mainUser?->full_name ?? null;
    }

    public function getAppParentId()
    {
        return $this->appRelation?->parentApplication?->id;
    }

    public function getAppParentName()
    {
        return $this->appRelation?->parentApplication?->mainUser?->full_name ?? null;
    }

    public function getAppSalesManagerName()
    {
        return $this->appRelation?->closerApplication?->appRelation?->closerApplication?->mainUser?->full_name ?? null;
    }

    public function getAcquisitionDelegatedName()
    {
        $account_manager = $this->appRelation->closerApplication;

        if ($account_manager) {
            if ($account_manager->temporaryAssignedLead->first()?->delegatedApp->id == \auth()->user()?->application_id) {
                return trans('content.me');
            } else {
                return $account_manager->temporaryAssignedLead->first()?->delegatedApp?->mainUser?->getUserHolderName();
            }
        }
    }

    public function getRetentionDelegatedName()
    {
        $account_manager = $this->appRelation->followerApplication;

        if ($account_manager) {
            if ($account_manager->temporaryAssignedLead->first()?->delegatedApp->id == \auth()->user()?->application_id) {
                return trans('content.me');
            } else {
                return $account_manager->temporaryAssignedLead->first()?->delegatedApp?->mainUser?->getUserHolderName();
            }
        }
    }

    public function inVacation(Application | null $closerApplication)
    {
        if (is_null($closerApplication)) {
            return;
        }

        $closerApplication->loadMissing('mainUser');

        $manager = $closerApplication->mainUser;

        $assign_to = $closerApplication->temporaryAssignedLead?->first();

        if ($assign_to) {
            $assign_to->loadMissing('delegatedApp.mainUser');

            $assign_to_role = $assign_to->delegatedApp?->mainUser?->role_id;
        }

        return $assign_to && $manager->role_id == $assign_to_role;
    }

    public function getRegulatedEntity()
    {
        $this->loadMissing('affiliateWebsite.regulationEntity');

        return ($this->affiliateWebsite?->regulationEntity?->name ?: $this->affiliateWebsite?->name) ?? trans('content.all_entities');
    }

    public function getReferralSource()
    {
        $referral = $source = null;

        if ($this->referral_id) {
            $referral = strtolower($this->referral->ref_code);
        }

        if (in_array($referral, ['other', 'campaign'])) {
            $source = $this->referral_value_id;
        } elseif (in_array($referral, Referral::$partnership_referrals) && $this->appRelation && $this->appRelation->parentApplication) {
            $userRelation = $this->appRelation->parentApplication->mainUser;
            $source = $userRelation->full_name ?? null;
        }

        return [
            'referral' => $referral,
            'source' => $source,
        ];
    }

    public function lastDeposit()
    {
        return $this->hasOne(Transaction::class)->whereHas(
            'transactionType',
            function ($t) {
                $t->keys(['deposit', 'deposit_correction']);
            }
        )->where('status', Transaction::STATUS_APPROVED)->latest('id');
    }

    public function getFirstName(): ?string
    {
        return $this->mainUser?->first_name == 'client' ? null : $this->mainUser?->first_name;
    }

    public function getTransactionStatusText($type): ?string
    {
        $transaction = $this->hasOne(Transaction::class)
            ->whereHas('transactionType', function ($t) use ($type) {
                if (is_array($type)) {
                    $t->keys($type);
                } else {
                    $t->key($type);
                }
            })->latest('id')->first();

        if (!$transaction) {
            return null;
        }

        return Transaction::$statuses[$transaction->status] ?? 'unknown';
    }

    public function getUtmCampaign()
    {
        $utmData = $this->applicationUtmData?->utm_data;

        if (is_string($utmData)) {
            $utmData = json_decode($utmData, true);
        }

        return $utmData['utm_campaign'] ?? null;
    }

    public function getApplicationSource()
    {
        return $this->mainUser?->isMobileReferral() ? 'mobile' : 'website';
    }

    public function hasRealAccount(): string
    {
        return $this->mtRealAccounts()->exists() ? 'Live' : 'Demo';
    }

    public function lastDepositDetails()
    {
        $amount = $this->lastDeposit?->rec_amount;
        if ($amount) {
            $source = $this->lastDeposit->source ? $this->lastDeposit?->paymentGateway->name : ' ';

            return $amount . " ($source)";
        }

        return;
    }

    public function lastWithdrawalDetails()
    {
        $amount = $this->lastWithdrawal?->rec_amount;
        if ($amount) {
            $source = $this->lastWithdrawal->source ? $this->lastWithdrawal?->paymentGateway->name : ' ';

            return $amount . " ($source)";
        }

        return;
    }

    public function temporaryAssignedLead()
    {
        return $this->hasMany(TemporaryAssignedLead::class, 'from_id')->activeVacation();
    }

    public function temporaryAssignedLeadActiveVacation()
    {
        return $this->hasMany(TemporaryAssignedLead::class, 'from_id')->activeVacation();
    }

    public function delegatedApp()
    {
        return $this->hasMany(TemporaryAssignedLead::class, 'to_id');
    }

    public function lastWithdrawal()
    {
        return $this->hasOne(Transaction::class)->whereHas('transactionType', function ($t) {
            $t->keys(['withdrawal', 'withdrawal_correction']);
        })->where('status', Transaction::STATUS_APPROVED)->latest('id');
    }

    public function canLoginByAffiliateWebsite()
    {
        if ($this->affiliate_website_id) {
            $this->loadMissing([
                'affiliateWebsite',
                'appType:id,name',
            ]);

            // if the cross domain enabled, let employees login to any domain
            if (config('domain.cross_domain.status') && $this->appType->name === AppType::EMPLOYEE) {
                return true;
            }

            $entityHost = $this->affiliateWebsite;

            // Extract aliases from the entity and filter out any empties.
            $aliases = array_filter(
                array_merge(
                    [$entityHost->name, $entityHost->crm_name, $entityHost->site_name],
                    $entityHost->aliases ?? []
                )
            );

            // Check if the current host matches one of the entity's aliases.
            if (!in_array(host_name(), $aliases, true)) {
                return false;
            }
        }

        return true;
    }

    public function getStatus()
    {
        $preApprovedStatus = false;

        if ($this->affiliateWebsite) {
            $affiliateWebsiteConfigs = resolve(AffiliateWebsiteConfigRepository::class)->getConfigForWebsite($this->affiliateWebsite);

            $preApproved = $affiliateWebsiteConfigs['app_pre_approved'] ?? false;

            if ($preApproved && $preApproved == 'yes') {
                $preApprovedStatus = true;
            }
        }

        $completed = $this->completed;
        $approved = $this->approved;

        $statuses = [
            '0' => [
                '-1' => 'rejected',
                '0' => 'incomplete',
                '1' => 'pre-approval',
                '2' => '-',
            ],
            '1' => [
                '-1' => 'rejected',
                '0' => 'pending approval',
                '1' => 'pending sign offer',
                '2' => '-',
            ],
            '2' => [
                '-1' => 'rejected',
                '0' => 'pending approval',
                '1' => 'pending approval',
                '2' => 'approved',
            ],
        ];

        // partner app types condition - change status 1,1 to 'pending sign offer'
        if ($this->appType && in_array($this->appType->name, AppType::$partnerAppTypes)) {
            $statuses[1][1] = 'pending sign offer';
        } else {
            // for non-partner types, status 1,1 becomes 'documents approved'
            $statuses[1][1] = 'documents approved';
        }

        if ($preApprovedStatus) {
            $statuses[2][1] = 'pre-approval';
        }

        return $statuses[$completed][$approved];
    }

    public function applicationActivity()
    {
        $user_activities = $this->mainUser->activities;

        $this->loadMissing([
            'mtAccount' => function ($q) {
                $q->withTrashed()->with('activities.causer');
            },
            'appAvailableGroups' => function ($q) {
                $q->withTrashed()->with('activities.causer');
            },
            'orders' => function ($q) {
                $q->withTrashed()->with('activities.causer');
            },
            'transaction' => function ($q) {
                $q->withTrashed()->with('activities.causer');
            },
            'appWallet' => function ($q) {
                $q->withTrashed()->with('activities.causer');
            },
            'appPaymentBank' => function ($q) {
                $q->withTrashed()->with('activities.causer');
            },
            'appPaymentGateway' => function ($q) {
                $q->withTrashed()->with('activities.causer');
            },
            'appRelation' => function ($q) {
                $q->withTrashed()->with('activities.causer');
            },
            'mainUser.userDocument' => function ($q) {
                $q->withTrashed()->with('activities.causer');
            },
            'mainUser.twoFactorDevices' => function ($q) {
                $q->withTrashed()->with('activities.causer');
            },
            'mainUser.userVerification' => function ($q) {
                $q->withTrashed()->with('activities.causer');
            },
        ]);

        foreach ($this->mtAccount as $mt_account) {
            $user_activities = $user_activities->merge($mt_account->activities);
        }

        foreach ($this->orders as $order) {
            $user_activities = $user_activities->merge($order->activities);
        }

        foreach ($this->transaction as $tx) {
            $user_activities = $user_activities->merge($tx->activities);
        }

        foreach ($this->appAvailableGroups as $group) {
            $user_activities = $user_activities->merge($group->activities);
        }

        foreach ($this->appWallet as $w) {
            $user_activities = $user_activities->merge($w->activities);
        }

        foreach ($this->appPaymentBank as $bank) {
            $user_activities = $user_activities->merge($bank->activities);
        }

        foreach ($this->appPaymentGateway as $gateway) {
            $user_activities = $user_activities->merge($gateway->activities);
        }

        if ($this->appRelation) {
            $user_activities = $user_activities->merge($this->appRelation->activities);
        }

        foreach ($this->mainUser->userDocument as $document) {
            $user_activities = $user_activities->merge($document->activities);
        }

        foreach ($this->mainUser->twoFactorDevices as $device) {
            $user_activities = $user_activities->merge($device->activities);
        }

        if ($this->mainUser->userVerification) {
            $user_activities = $user_activities->merge($this->mainUser->userVerification->activities);
        }

        $application_activities = $this->activities;

        $user_activities = $user_activities->merge($application_activities);

        // data filter
        if ($ip_address = request()->ip_address) {
            $user_activities = $user_activities->filter(function ($activity) use ($ip_address) {
                return $activity->ip_address == $ip_address;
            });
        }

        if ($from_date = request()->from_date) {
            $from_date = Carbon::parse($from_date)->startOfDay();
            $user_activities = $user_activities->filter(function ($activity) use ($from_date) {
                return $activity->created_at >= $from_date;
            });
        }

        if ($to_date = request()->to_date) {
            $to_date = Carbon::parse($to_date)->endOfDay();
            $user_activities = $user_activities->filter(function ($activity) use ($to_date) {
                return $activity->created_at <= $to_date;
            });
        }

        if ($subject_type = request()->subject_type) {
            $user_activities = $user_activities->filter(function ($activity) use ($subject_type) {
                return $activity->subject_type == $subject_type;
            });
        }

        return $user_activities->sortByDesc('created_at');
    }

    public function getRecipient($id)
    {
        $app_ids = AppRelation::query()
            ->where('child_app_id', $id)
            ->whereNotIn('follower_app_id', [auth()->user()?->application_id])
            ->pluck('follower_app_id')
            ->toArray();

        $rec_users = User::query()
            ->whereIntegerInRaw('application_id', $app_ids)
            ->select('first_name', 'last_name', 'application_id')
            ->get();

        $rec_user_names = [];
        foreach ($rec_users as $u) {
            $rec_user_names[$u->application_id] = $u->first_name . ' ' . $u->last_name;
        }

        return $rec_user_names;
    }

    public function getContactName($reminder)
    {
        $reminder->loadMissing('userApplication.mainUser');

        return $reminder->userApplication?->mainUser?->full_name;
    }

    public function getContactUrl($reminder)
    {
        return route('manage-applications.show', $reminder->model_id);
    }

    public function getReminderLink($id)
    {
        return route('manage-applications.show', $id);
    }

    public function createAppEligibilityQuestions()
    {
        $questions = [];

        // check if user has old answered questions
        $this->userEligibility()->whereHas('asicQuestion', function ($q) {
            $q->where('type', AsicQuestion::WHOLESALE);
        })->whereHas('asicAnswer')->delete();

        // get non answered user questions
        $q_ids = $this->userEligibility()
            ->whereHas('asicQuestion', function ($q) {
                $q->where('type', AsicQuestion::WHOLESALE);
            })
            ->whereDoesntHave('asicAnswer')
            ->pluck('asic_question_id')
            ->toArray();

        if (!$q_ids) {
            // get numeric questions
            $numeric_questions = AsicQuestion::query()->whereHas('asicAnswer')
                ->where('type', AsicQuestion::WHOLESALE)
                ->where('is_numeric', '1')
                ->inRandomOrder()->limit(5)->pluck('id')->toArray();

            // get non_numeric questions
            $non_numeric_questions = AsicQuestion::query()->whereHas('asicAnswer')
                ->where('type', AsicQuestion::WHOLESALE)
                ->where('is_numeric', '0')
                ->inRandomOrder()->limit(5)->pluck('id')->toArray();

            $all_questions = array_merge($numeric_questions, $non_numeric_questions);

            // if there is any issue and questions count isn't 10
            if (count($all_questions) != 10) {
                return false;
            } else {
                foreach ($all_questions as $question) {
                    $question = [
                        'application_id' => $this->id,
                        'asic_question_id' => $question,
                    ];
                    $questions[] = $question;
                }
                $q_ids = $this->userEligibility()->createMany($questions)->pluck('asic_question_id')->toArray();
            }
        }

        $questions = $this->userEligibility()->whereHas('asicQuestion', function ($q) use ($q_ids) {
            $q->where('type', AsicQuestion::WHOLESALE)->whereIn('id', $q_ids);
        })->with('asicQuestion.asicAnswer')->get();

        return $questions;
    }

    public function isRejected()
    {
        return $this->approved == Application::REJECTED;
    }

    public function isActive()
    {
        return !$this->disabledApplication && !$this->archivedApplication && !$this->suspendedApplication;
    }

    public function getApplicationIdByReferralHash(string $token): mixed
    {
        // Decrypt the referral token to check if it belongs to a group or shared group
        $referralHash = IngotHelper::decryptReferralToken($token);

        if (is_array($referralHash)) {
            // Check if the hash contains a group ID
            if (!empty($referralHash['group_ids'])) {
                $group = MtGroup::query()->where('id', $referralHash['group_ids'])->first();
                if ($group) {
                    return $group->mtAccount?->application?->id;
                }
            }

            // Check if the hash contains a direct application ID
            if (!empty($referralHash['app_id'])) {
                return $referralHash['app_id'];
            }

            // Check if the hash contains a shared group ID
            if (!empty($referralHash['mt_group_shared_id'])) {
                $sharedGroup = MtGroupShared::query()->where('id', $referralHash['mt_group_shared_id'])->first();
                if ($sharedGroup) {
                    return $sharedGroup->application?->id;
                }
            }
        }

        // Decrypt the token as an app offer referral hash
        $appOfferHash = IngotHelper::decryptReferralTokenAppOffer($token);
        if (is_array($appOfferHash)) {
            return $appOfferHash['parent_app_id'];
        }

        // Check if the token matches a static referral hash for an application
        $application = Application::query()->where('referral_hash', $token)->first();
        if ($application) {
            return $application->id;
        }

        // Return null if no valid application ID is found
        return null;
    }

    public function getApplicationWallet()
    {
        return $this->mainAppWallet ? $this->mainAppWallet : $this->appMtWallet;
    }

    public function getApplicationWalletBalance()
    {
        try {
            $wallet = $this->getApplicationWallet();
            if ($wallet) {
                if ($wallet instanceof AppWallet) {
                    return  [
                        'balance' => number_format($wallet->balance, 4),
                        'currency' => $wallet->currency?->code
                    ];
                } elseif ($wallet instanceof MtAccount) {
                    return  [
                        'balance' => number_format($wallet->balance, 4),
                        'currency' => $wallet->mtGroup?->currency?->code
                    ];
                }
            }
        } catch (Throwable $e) {
            return;
        }
    }

    public function getStatusBadge(): string
    {
        $statusBudgeClass = 'badge-outline-warning';
        switch ($this->approved) {
            case '2':
                $statusBudgeClass = 'badge-outline-success';

                break;
            case '-1':
                $statusBudgeClass = 'badge-outline-danger';

                break;
            default:
                if ($this->getStatus() == 'pre-approval') {
                    $statusBudgeClass = 'badge-outline-secondary';
                }

                break;
        }

        return $statusBudgeClass;
    }

    public function canBeEditable()
    {
        $is_editable = true;

        if (in_array(auth()->user()?->role?->name, Role::$account_manager_roles) && $this->approved == '2') {
            if ($this->affiliateWebsite?->iso != 'jo' || ($this->affiliateWebsite?->iso == 'jo' && !$this->hasPendingComplianceOrder())) {
                $is_editable = false;
            }
        }

        return $is_editable;
    }

    public function hasPendingComplianceOrder()
    {
        return $this->orders()->where('status', '0')->whereHas('orderType', function ($q) {
            $q->where('key', 'compliance_review');
        })->exists();
    }

    public function belongsToAgentApp()
    {
        $relation_site_referral = $status = false;

        $relation = $this->appRelation?->parentApplication;
        if ($relation && $relation->appType->name == 'agent') {
            $relation_site_referral = $relation->affiliateWebsite?->name;
            $status = true;
        }

        return [
            'status' => $status,
            'affiliate_website' => $relation_site_referral,
            'agent_app_id' => $relation->id ?? null,
        ];
    }

    public function isBelongsToAgentApp()
    {
        return $this->belongsToAgentApp()['agent_app_id'];
    }

    public static function getApplicationsManagers($available_apps, $roles, $active_only = true)
    {
        $apps = $available_apps->whereHas('user.role', function ($r) use ($roles) {
            $r->whereIn('name', $roles);
        });

        if ($active_only) {
            $apps->active();
        }

        return $apps->get('id');
    }

    public function disableApplicationFeature()
    {
        return $this->hasMany(DisableApplicationFeature::class);
    }

    public function latestDisableApplicationFeatureStatus()
    {
        return $this->hasOne(DisableApplicationFeature::class)->latestOfMany();
    }

    public function isAllowWithdrawal()
    {
        $withdrawal_disabled = $this->latestDisableApplicationFeatureStatus()
            ->active()
            ->whereHas('disableType', function ($q) {
                $q->where('key', 'disable_withdraw');
            })->exists();

        if ($withdrawal_disabled) {
            return false;
        }

        if (!$this->mainUser->canAny(['auth-withdrawal-restriction', 'auth-withdrawal'])) {
            return false;
        }

        return true;
    }

    public static function departmentMembersList($role_name, $user = null)
    {
        return  User::query()
            ->whereHas('application', function ($a) use ($user) {
                $a->userApplications($user)->active();
            })->whereHas('role', function ($q) use ($role_name) {
                $q->whereIn('name', $role_name);
            })->get([
                'application_id',
                'first_name',
                'last_name',
            ])->mapWithKeys(function ($u) {
                return [
                    $u->application_id => [
                        'id' => $u->application_id,
                        'full_name' => $u->first_name . ' ' . $u->last_name ?? '',
                    ],
                ];
            })->toArray();
    }

    public static function agentsList()
    {
        return Application::query()
            ->whereHas('mainUser.role', function ($role) {
                $role->where('name', Role::$agent_roles);
            })
            ->active()
            ->with('mainUser')
            ->get()
            ->map(function ($application) {
                return [
                    'name' => $application->mainUser->first_name . ' ' . $application->mainUser->last_name,
                    'application_id' => $application->id,
                ];
            })
            ->pluck('name', 'application_id')
            ->toArray();
    }

    public static function registrationsPerAcquisition($acquisition, $date)
    {
        $carbonDate = Carbon::parse($date);
        $month = $carbonDate->format('m');
        $year = $carbonDate->format('Y');

        return AppRelation::query()
            ->select('closer_app_id', DB::raw('COUNT(child_app_id) as client_count , CONCAT(users.first_name , " " , users.last_name) as name'))
            ->leftJoin('users', 'closer_app_id', '=', 'users.application_id')
            ->whereMonth('app_relations.created_at', '=', $month)
            ->whereYear('app_relations.created_at', '=', $year)
            ->whereIntegerInRaw('closer_app_id', $acquisition)
            ->groupBy('first_name', 'last_name', 'closer_app_id')
            ->get()->groupBy('name')->map(function ($items) {
                return $items->sum('client_count');
            })
            ->toArray();
    }

    public function isEligibleForManaf()
    {
        if (!config('services.manaf.enabled')) {
            return false;
        }

        if ($this->mainUser->isTest()) {
            return false;
        }

        return $this->hasDeposit()
            ->hasReal()
            ->approved()
            ->completed()
            ->whereHas('affiliateWebsite', function ($q) {
                $q->where('iso', 'jo');
            })
            ->where('id', $this->id)
            ->exists();
    }

    public function isEligibleForSecureStart(): bool
    {
        $platforms = TradingPlatform::getUserAvailablePlatforms($this->mainUser, 'real');

        if (empty($platforms)) {
            return false;
        }

        $params = new Request([
            'account_type' => 'real',
            'trading_platform' => array_keys($platforms),
        ]);

        return TradingGroupEligibilityService::hasFirstFreeTraderGroup($params, $this->mainUser);
    }

    public function isEligibleForIngotAe(): bool
    {
        $user = $this->mainUser;

        $threshold = Carbon::create(2025, 2, 28)->startOfDay();

        $isCreatedOnOrAfterThreshold = $this->created_at?->greaterThanOrEqualTo($threshold) ?? false;
        $isGlobalAffiliate = $this->affiliateWebsite?->iso === 'global';
        $hasClientRole = in_array($user?->role?->name, Role::$client_roles, true);

        // Client under global affiliate created on/after the threshold date
        if (!($isCreatedOnOrAfterThreshold && $isGlobalAffiliate && $hasClientRole)) {
            return false;
        }

        // Referred by INGOT AE
        if (in_array($this->referral?->ref_code, Referral::$ingot_ae_referrals, true)) {
            return true;
        }

        // Account manager or parent linked to AE
        return collect([
            $this->appRelation?->parentApplication?->mainUser?->role?->display_name,
            $this->appRelation?->closerApplication?->mainUser?->role?->display_name,
        ])->filter()->contains(fn (string $name) => Str::contains(Str::upper($name), 'AE'));
    }

    public function isEligibleForDubaiExpo()
    {
        return $this->referral?->ref_code == 'expo-dubai-2025';
    }

    public function isEligibleForGlobalCampaign()
    {
        return auth()->user()?->can('subscribe-global-ramadan-campaign');
    }

    public static function isAppType($type, User $user)
    {
        $account_type = $user->application->appType()->first();
        $account_type_name = $account_type->name;

        if ($account_type_name == $type) {
            return true;
        } else {
            return false;
        }
    }

    public static function isArchived(User $user)
    {
        return $user->application?->archivedApplication;
    }
}
