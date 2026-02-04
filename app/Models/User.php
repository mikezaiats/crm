<?php

namespace App\Models;

use App\Models\Scopes\UserScopes;

use App\Enums\UserPreferencesKeysEnum;
use App\Helpers\TranslationHelper;
use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use App\Casts\ConfidentialMaskCast;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Passport\HasApiTokens;
use App\Mail\MemberResetPassword;
use Illuminate\Support\Facades\Mail;

class User extends Authenticatable
{
    use HasFactory;
    use SoftDeletes;
    use UserScopes;
    use Notifiable;
    use TimezoneAware;
    use ActivityLog;
    use HasApiTokens;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'email' => ConfidentialMaskCast::class,
        'phone' => ConfidentialMaskCast::class,
    ];

    public static $age_ranges = [
        '18-29' => '18-29 years',
        '30-39' => '30-39 years',
        '40-49' => '40-49 years',
        '50-59' => '50-59 years',
        '60+' => '60+ years',
    ];

    public static $test_keywords = [
        'test', 'dummy', 'sample', 'demo',
        'example', 'sandbox', 'mailinator',
        'invalid', 'spoof', 'tempmail', 'fake',
        'internal', 'uat'
    ];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($user) {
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

            foreach ($user->watchLists()->get() as $list) {
                $list->WatchListApplications()->delete();
                $list->WatchListMtAccounts()->delete();
            }
            $user->watchLists()->delete();
            $user->pageViews()->delete();
            $user->userDocument()->delete();
            $user->userLoginLog()->delete();
            $user->errorLogs()->delete();
            $user->sessions()->delete();
            $user->socialAccounts()->delete();
            $user->comments()->delete();
            $user->contacts()->delete();
            $user->temporaryData()->delete();
            $user->userVerification()->delete();
            $user->userDocumentReviews()->delete();
            $user->orders()->delete();
            $user->orderLogs()->delete();
            $user->userSourceOfFundAnswers()->delete();
            $user->userExtra()->delete();
            $user->partnershipLead()->delete();
            $user->assignedContacts()->update(['assigned_user_id' => null]);
            $user->assignedContactRequests()->update(['assigned_user_id' => null]);
            $user->assignedInstitutionalContactRequest()->update(['assigned_user_id' => null]);
            $user->registrationToken()->delete();
            $user->userTermConfirmation()->delete();
            $user->userPreference()->delete();
        });
    }

    public static function userRoleSettings()
    {
        $application_ids = Application::activeAppIds();

        return User::query()->whereIntegerInRaw('application_id', $application_ids);
    }

    public static function getAccountManager($app_id = null)
    {
        if (!$app_id) {
            $app_id = auth()->user()?->application_id;
        }

        $follower_app_id = AppRelation::query()
            ->where('child_app_id', $app_id)
            ->pluck('follower_app_id')
            ->first();

        if ($follower_app_id) {
            return self::getAccountFollower($app_id);
        }

        return self::getAccountCloser($app_id);
    }

    public static function getAccountManagers($app_id = null)
    {
        if (!$app_id) {
            $app_id = auth()->user()?->application_id;
        }

        $user_application = AppRelation::query()
            ->when(is_array($app_id), function ($q) use ($app_id) {
                $q->whereIn('child_app_id', (array) $app_id);
            }, function ($q) use ($app_id) {
                $q->where('child_app_id', (int) $app_id);
            })
            ->with([
                'followerApplication.mainUser',
                'closerApplication.mainUser'
            ])
            ->first();

        if ($user_application) {
            return collect(array_filter([
                $user_application->followerApplication?->mainUser,
                $user_application->closerApplication?->mainUser,
            ]));
        }
    }

    public static function getAccountFollower($app_id = null)
    {
        if (!$app_id) {
            $app_id = auth()->user()?->application_id;
        }

        return User::query()->whereHas('application.followDealAppRelation', function ($a) use ($app_id) {
            $a->where('child_app_id', $app_id);
        })->first();
    }

    public static function getAccountCloser($app_id = null)
    {
        if (!$app_id) {
            $app_id = auth()->user()?->application_id;
        }

        return User::query()->whereHas('application.closeDealAppRelation', function ($a) use ($app_id) {
            $a->where('child_app_id', $app_id);
        })->first();
    }

    public static function getAccountReferral($app_id = null)
    {
        if (!$app_id) {
            $app_id = auth()->user()?->application_id;
        }

        return User::query()->whereHas('application.parentDealAppRelation', function ($a) use ($app_id) {
            $a->where('child_app_id', $app_id);
        })->first();
    }

    public static function getUserById($userId)
    {
        return self::query()->where('id', $userId)->first();
    }

    public static function getUserByAppId($appId)
    {
        return self::query()->where('application_id', $appId)->first();
    }

    public static function getUserByLogin($login)
    {
        return self::whereHas('application.mtAccount', function ($a) use ($login) {
            $a->where('login', $login);
        })->first();
    }

    public function registrationToken()
    {
        return $this->hasOne(RegistrationToken::class);
    }

    public function timezone()
    {
        return $this->belongsTo(Timezone::class);
    }

    public function latestTimezone()
    {
        $time_zone = null;
        if ($last_ip = $this->latestLogin?->ip_address) {
            $geo_location = geo_location($last_ip);
            if ($geo_location && isset($geo_location->time_zone)) {
                $time_zone = $geo_location?->time_zone?->name ?? null;
            }
        }

        if (!$time_zone) {
            $time_zone = $this->country?->timezone?->name ?? null;
        }

        return $time_zone;
    }

    public function currentTimezone()
    {
        return $this->country?->timezone?->name ?? null;
    }

    public function flagTypes()
    {
        return $this->belongsTo(FlagType::class, 'id', 'admin_user_id');
    }

    public function userTermConfirmation()
    {
        return $this->hasOne(UserTermConfirmation::class);
    }

    public function pageViews()
    {
        return $this->hasMany(PageView::class);
    }

    public function phones(): HasMany
    {
        return $this->hasMany(UserPhone::class);
    }

    public function clientCalls()
    {
        return $this->hasMany(CallHistory::class, 'client_user_id', 'id');
    }

    public function agentCalls()
    {
        return $this->hasMany(CallHistory::class, 'agent_user_id', 'id');
    }

    public function agentCallsCurrentMonth()
    {
        return $this->agentCalls()->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
    }

    public function agentSuccessfulCallsCurrentMonth()
    {
        return $this->agentCallsCurrentMonth()->where('duration', '>=', 90);
    }

    public function userPoliticallyPersonAnswers()
    {
        return $this->hasMany(UserPoliticallyPersonAnswer::class);
    }

    public function partnershipLead()
    {
        return $this->hasOne(PartnershipLead::class);
    }

    public function userSourceOfFundAnswers()
    {
        return $this->hasMany(UserSourceOfFundAnswer::class);
    }

    public function ticketRate()
    {
        return $this->hasMany(TicketRate::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function userExtra()
    {
        return $this->hasOne(UserExtra::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function orderLogs()
    {
        return $this->hasMany(OrderLog::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'admin_user_id');
    }

    public function userDocumentReviews()
    {
        return $this->hasMany(UserDocumentReview::class);
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    public function assignedContacts()
    {
        return $this->hasMany(Contact::class, 'assigned_user_id');
    }

    public function assignedContactRequests()
    {
        return $this->hasMany(ContactRequest::class, 'assigned_user_id');
    }

    public function assignedInstitutionalContactRequest()
    {
        return $this->hasMany(InstitutionalContactRequest::class, 'assigned_user_id');
    }

    public function watchLists()
    {
        return $this->hasMany(WatchList::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function errorLogs()
    {
        return $this->hasMany(ErrorLog::class);
    }

    public function socialAccounts()
    {
        return $this->hasMany(SocialAccount::class);
    }

    public function sessions()
    {
        return $this->hasMany(Session::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function userCitizenship()
    {
        return $this->belongsTo(Country::class, 'citizenship_id');
    }

    public function language()
    {
        return $this->belongsTo(Language::class, 'pref_lang');
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function userDocument()
    {
        return $this->hasMany(UserDocument::class);
    }

    public function temporaryUserDocument()
    {
        return $this->hasMany(TemporaryUserDocument::class);
    }

    public function userLoginLog()
    {
        return $this->hasMany(UserLoginLog::class);
    }

    public function latestLoginLog()
    {
        return $this->hasOne(UserLoginLog::class)->latestOfMany();
    }

    public function temporaryData()
    {
        return $this->hasOne(TemporaryData::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function totalTickets()
    {
        return $this->hasMany(Ticket::class)->where('status', '!=', '1')->count();
    }

    public function totalComplaints()
    {
        return $this->hasMany(Complaint::class)->where('status', '!=', '1')->count();
    }

    public function lastTicket()
    {
        return $this->hasOne(Ticket::class)->latestOfMany();
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    public function lastComplaint()
    {
        return $this->hasOne(Complaint::class)->latestOfMany();
    }

    public function userQuestionAnswers()
    {
        return $this->hasMany(UserQuestionAnswer::class);
    }

    public function userVerification()
    {
        return $this->hasOne(UserVerification::class);
    }

    public function gender()
    {
        return $this->belongsTo(Gender::class);
    }

    public function companyHolder()
    {
        return $this->hasOne(CompanyHoldersOwners::class);
    }

    public function webinarAssignee()
    {
        return $this->belongsToMany(WebinarAssignee::class, 'webinar_assignees');
    }

    public function webinarUsers()
    {
        return $this->hasMany(WebinarUser::class);
    }

    public function webinar()
    {
        return $this->belongsToMany(Webinar::class)->withTimestamps();
    }

    public function latestLogin()
    {
        return $this->hasOne(UserLoginLog::class)->latestOfMany();
    }

    public function emailTemplates()
    {
        return $this->hasMany(MailTemplate::class);
    }

    public function newLicenseConfirmation()
    {
        return $this->hasOne(NewLicenseConfirmation::class);
    }

    public function amlResult()
    {
        return $this->hasOne(AmlResult::class);
    }

    public function userPreferences()
    {
        return $this->hasOne(UserPreference::class);
    }

    public function Restriction()
    {
        return $this->hasOne(UserRestriction::class);
    }

    public function twoFactorDevices(): HasMany
    {
        return $this->hasMany(User2FADevice::class);
    }

    public function confirmedTwoFactorDevices(): HasMany
    {
        return $this->hasMany(User2FADevice::class)->confirmed(true);
    }

    public function sendPasswordResetNotification($token)
    {
        Mail::to($this->email)->send(new MemberResetPassword($this, $token));
    }

    public function hasAccess(array $permissions): bool
    {
        if ($this->role->hasAccess($permissions)) {
            return true;
        }

        return false;
    }

    public function hasRole($role)
    {
        return $this->role()->get()->contains('name', $role);
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getEnglishUserName()
    {
        $name = $this->getUserHolderName();

        if (!(strlen($name) != strlen(utf8_decode($name)))) {
            return $name;
        }

        $userExtra = $this->userExtra;
        if (!$userExtra || blank($userExtra->english_full_name)) {
            return TranslationHelper::getGoogleTranslation($name);
        }

        return  !blank($userExtra->english_full_name) ? $userExtra->english_full_name : $name;
    }

    public function getEnglishUserAddress()
    {
        $address = $this->getUserAddress();

        return TranslationHelper::getGoogleTranslation($address);
    }

    public function getEnglishUserCity()
    {
        $city = $this->getUserCity();

        if (!(strlen($city) != strlen(utf8_decode($city)))) {
            return $city;
        }

        return TranslationHelper::getGoogleTranslation($city);
    }

    public function getAgeAttribute()
    {
        return Carbon::parse($this->birthdate)->age;
    }

    public function getUserPhone()
    {
        if (in_array($this->application?->appType?->name, AppType::$corporateAppTypes)) {
            return $this->application->company->business_phone ?? '-';
        } else {
            return $this->phone ?? '-';
        }
    }

    public function getUserAnnualIncome($ids)
    {
        $this->loadMissing('userSourceOfFundAnswers.sourceOfFundAnswer');

        return $this->userSourceOfFundAnswers->whereIn('source_of_fund_question_id', $ids)->first()->sourceOfFundAnswer->name ?? '-';
    }

    public function getUserTradingExperience($ids)
    {
        return $this->userSourceOfFundAnswers->whereIn('source_of_fund_question_id', $ids)->first()->sourceOfFundAnswer->name ?? '-';
    }

    public function getUserAddress()
    {
        if (in_array($this->application?->appType?->name, AppType::$corporateAppTypes)) {
            return $this->application->company->registered_address ?? '-';
        } else {
            return $this->address ?? '-';
        }
    }

    public function getUserCity()
    {
        return $this->city ?? null;
    }

    public function getUserHolderName()
    {
        $this->loadMissing('application.appType');
        if (in_array($this->application?->appType?->name, AppType::$corporateAppTypes)) {
            $this->loadMissing('application.company');
            $name = $this->application->company?->company_name;
        } else {
            $name = $this->full_name;
        }

        return Str::limit(trim($name), 30);
    }

    public function getUserCountry()
    {
        $this->loadMissing('application.appType');
        if (in_array($this->application?->appType?->name, AppType::$corporateAppTypes)) {
            $this->loadMissing('application.company.country');

            return $this->application->company->country->name ?? '-';
        } else {
            $this->loadMissing('country');

            return $this->country->name ?? '-';
        }
    }

    public function getUserHolderCitizen()
    {
        $this->loadMissing('userCitizenship');

        return $this->userCitizenship->nationality ?? '-';
    }

    public function getUserThemeMode()
    {
        $userTheme = 'light';
        $themePreference = user_preferences(
            key: UserPreferencesKeysEnum::THEME,
            user: $this
        );

        if ($themePreference) {
            $userTheme = $themePreference;
        }

        return $userTheme;
    }

    public static function getActiveCloserUsers()
    {
        return self::whereHas('application', function ($application) {
            $application->userApplications()
                ->where(function ($a) {
                    $a->where(function ($status) {
                        $status->active();
                    })->orWhere(function ($status) {
                        $status->inActive()->whereHas('closeDealAppRelation');
                    });
                });
        })->whereHas('role', function ($role) {
            $role->whereIn('name', Role::$account_manager_roles);
        })->select(DB::raw("CONCAT(first_name,' ',last_name) AS name"), 'application_id')
            ->pluck('name', 'application_id')
            ->toArray();
    }

    public static function getActiveFollowerUsers()
    {
        return self::whereHas('application', function ($application) {
            $application->userApplications()
                ->where(function ($a) {
                    $a->where(function ($status) {
                        $status->active();
                    })->orWhere(function ($status) {
                        $status->inActive()->whereHas('followDealAppRelation');
                    });
                });
        })->whereHas('role', function ($role) {
            $role->whereIn('name', Role::$account_manager_roles);
        })->select(DB::raw("CONCAT(first_name,' ',last_name) AS name"), 'application_id')
            ->pluck('name', 'application_id')
            ->toArray();
    }

    public static function getAllAccountManagerUsers()
    {
        return self::whereHas('application', function ($application) {
            $application->userApplications();
        })->whereHas('role', function ($role) {
            $role->whereIn('name', Role::$account_manager_roles);
        })->select(DB::raw("CONCAT(first_name,' ',last_name) AS name"), 'application_id')
            ->pluck('name', 'application_id')
            ->toArray();
    }

    public function getAvailableMailTemplates()
    {
        $child_app_ids = AppParentRelation::whereJsonContains('child_app_ids', (int) $this->application->id)->pluck('parent_app_id')->toArray() ?? [];

        return MailTemplate::whereIn('user_id', $child_app_ids)->orWhere('user_id', auth()->user()?->id)->get();
    }

    public function storeJobTitle($jobTitle)
    {
        $userExtra = $this->userExtra ?? new UserExtra();
        $userExtra->job_title = $jobTitle;
        $userExtra->user_id = $this->id;
        $userExtra->save();
    }

    public function isAdmin()
    {
        return in_array($this->role?->name, Role::$admin_role);
    }

    public function isClient()
    {
        return in_array($this->role?->name, Role::$client_roles);
    }

    public static function canEditWhileImpersonating()
    {
        $session = request()->session();

        if ($session->has('original_user_id')) {
            $userId = $session->get('original_user_id');
            $user = User::query()->with('role')->find($userId);

            if ($user && $user->isAdmin()) {
                return true;
            }
        }

        return false;
    }

    public function isUnderAgent($application)
    {
        $application->loadMissing('appRelation.parentApplication.appType');

        return in_array($application->appRelation?->parentApplication?->appType->name, AppType::$partnerAppTypes);
    }

    public function isIpAllowed($restriction, $ip = null): bool
    {
        $ip ??= ip_address();

        // Check if the IP is explicitly allowed by user restrictions, if IPs are specified
        $user_ips = $restriction->ip_addresses ?? [];
        if (!empty($user_ips) && in_array($ip, $user_ips)) {
            return true; // IP is allowed by user restriction
        }

        // If user restriction IPs are empty or do not allow the IP, check role IPs, if specified
        $role_ips = $this->role->ip_addresses ?? [];
        if (!empty($role_ips) && !in_array($ip, $role_ips)) {
            return false; // IP is not allowed by role
        }

        return true; // IP is allowed if no restrictions are set or if it passes the role check
    }

    public function isActionAllowed(UserRestriction $restriction, string $routeName): bool
    {
        $action = $this->getAction($routeName);

        return $action && ($restriction->actions_bitmask & $action);
    }

    public function getAction(string $routeName): ?int
    {
        return match ($routeName) {
            'login' => UserRestriction::ACTION_LOGIN,
            'password.reset' => UserRestriction::ACTION_RESET_PASSWORD,
            default => null,
        };
    }

    public function acceptedAccountFormVersions(): BelongsToMany
    {
        return $this->belongsToMany(
            AccountFormVersion::class,
            'account_form_version_user',
            'user_id',
            'account_form_version_id'
        )
        ->withPivot(['accepted_at', 'notified'])
        ->using(AccountFormVersionUser::class);
    }

    public function passwords(): HasMany
    {
        return $this->hasMany(UserPassword::class);
    }

    public function latestPassword()
    {
        return $this->hasOne(UserPassword::class)->latestOfMany();
    }

    public function isPasswordExpired(): bool
    {
        $passwordsExpiryDuration = site_config(
            key: 'passwords_expiry_duration',
            affiliateName: $this->application?->affiliate?->name
        );

        if (!$passwordsExpiryDuration) {
            return false;
        }

        if (in_array($passwordsExpiryDuration, ['0', 'never'])) {
            return false;
        }

        if ($this->passwords->isEmpty()) {
            return true;
        }

        $lastPassword = $this->passwords->last();

        return Carbon::parse($lastPassword->getRawOriginal('created_at'))->diffInDays(now()) >= (int) $passwordsExpiryDuration;
    }

    public function generateIdwiseJourneysUrl(): ?string
    {
        $affiliateIso = $this->application?->affiliateWebsite?->iso;

        if (!$affiliateIso) {
            return null;
        }

        $journeysUsername = affiliate_config_key('idwise_username', $affiliateIso);
        $studioUrl = affiliate_config_key('idwise_studio_url', $affiliateIso);

        $idwiseJourneyId = $this->userExtra?->idwise_journey_id;

        if ($studioUrl && $journeysUsername && $idwiseJourneyId) {
            // Return the URL to the user's journey in Idwise Studio
            return "{$studioUrl}/{$journeysUsername}/{$idwiseJourneyId}";
        }

        return null;
    }

    public function generateUniqueUsernameByEmail($email = null)
    {
        if (empty($email)) {
            $email = $this->email;
        }

        // Extract the username part from the email before the '@'
        $username = strstr(strtolower($email), '@', true);

        // Ensure the base username is at least 6 characters long
        if (strlen($username) < 6) {
            $username = str_pad($username, 6, '1'); // Pad with '1' to make it 6 characters
        }

        // Fetch all usernames that start with the base username and are followed by a number
        // This query reduces the number of records to process by fetching only relevant usernames
        $existingUsernames = UserExtra::query()->where('username', 'LIKE', $username . '%')
            ->pluck('username')
            ->filter(function ($name) use ($username) {
                return preg_match('/^' . preg_quote($username, '/') . '\d*$/', $name);
            });

        if ($existingUsernames->isEmpty() || !$existingUsernames->contains($username)) {
            // If no existing usernames match the pattern or the exact username is not taken
            return $username;
        }

        // Find the next available unique username by incrementing the suffix number
        $i = 1;
        do {
            $username .= $i;
            $i++;
        } while ($existingUsernames->contains($username));

        return $username;
    }

    public function isMobileReferral(): bool
    {
        return $this->application?->referral?->ref_code == 'mobile-app';
    }

    public function isAnonymous()
    {
        return in_array(strtolower($this->first_name), ['client', 'anonymous']) || blank($this->first_name);
    }

    public function isTest(): bool
    {
        $keywords = self::$test_keywords;

        $latest_login_log = $this->latestLoginLog;

        $local_ips = array_keys(UserLoginLog::$local_ip_address_lookup);

        if (!is_null($latest_login_log?->ip_address) && !in_array($latest_login_log?->ip_address, $local_ips)) {
            // client from outside local/test IPs
            return false;
        }

        // keyword exists in any attribute
        $attributes_to_check = array_filter([
            strtolower(trim($this->first_name)),
            strtolower(trim($this->last_name)),
            strtolower(trim($this->email)),
        ]);

        foreach ($attributes_to_check as $attribute) {
            foreach ($keywords as $keyword) {
                if (Str::contains($attribute, $keyword)) {
                    return true;
                }
            }
        }

        return false;
    }

    public function mobileDevices(): HasMany
    {
        return $this->hasMany(UserMobileDevice::class);
    }

    public function isLegalDocumentsSent(): bool
    {
        $this->loadMissing('userExtra');

        if (!$this->userExtra) {
            return false;
        }

        return !blank($this->userExtra->legal_docs_signed_at);
    }

    public function temporaryDocuments(): MorphMany
    {
        return $this->morphMany(TemporaryUserDocument::class, 'documentable');
    }
}
