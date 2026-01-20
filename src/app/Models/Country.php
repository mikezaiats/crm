<?php

namespace App\Models;

use App\Models\Scopes\CountryScopes;

use App\Traits\Cacheable;
use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Country extends TranslationModel
{
    use SoftDeletes;
    use CountryScopes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;
    use Cacheable;

    public static $tax_countries = ['US', 'CA'];

    public const REGIONS = [
        'Africa',
        'Arab States',
        'Asia & Pacific',
        'Europe',
        'North America',
        'South America',
    ];

    public static array $otpChannels = [
        'sms' => 'SMS',
        'email' => 'Email',
    ];

    protected $guarded = ['id'];

    protected $translatable = ['name', 'nationality'];

    protected $perPage = 50;

    protected $casts = [
        'websites' => 'array',
        'nationalities_websites' => 'array',
        'otp_verification_channels' => 'array',
    ];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($country) {
            $country->userCountries()->update(['country_id' => null]);
            $country->userCitizenships()->update(['citizenship_id' => null]);
            $country->userLogCountries()->update(['country_id' => null]);
            $country->userLogCitizenships()->update(['citizenship_id' => null]);
            $country->companies()->update(['country_id' => null]);
            $country->CompanyHoldersOwnerCountry()->update(['country_id' => null]);
            $country->CompanyHoldersOwnerCitizenship()->update(['citizenship_id' => null]);
            $country->contracts()->update(['country_id' => null]);
            $country->institutionalContactRequests()->update(['country_id' => null]);
            $country->contactRequests()->update(['country_id' => null]);
            $country->careers()->update(['country_id' => null]);
            $country->campaignLeads()->update(['country_id' => null]);
            $country->appPaymentBanks()->update(['country_id' => null]);
            $country->paymentGatewayExceptions()->delete();
            $country->provinces()->delete();
            $country->universities()->delete();
        });
    }

    public static function getCountries($all = false, $except = [], $with_relations = [])
    {
        if ($all) {
            $relations = ['translations'];

            if (!empty($with_relations)) {
                $relations = array_merge($relations, $with_relations);
            }

            $countries = self::orderBy('name')->with($relations)->get();
        } else {
            $specs = [
                'order_by' => 'name',
                'order_by_type' => 'asc',
                'with_relations' => ['translations'],
            ];

            if ($except && is_array($except)) {
                $specs['where_not_in_arr'] = ['country_code' => $except];
            }

            $countries = self::getData(new self(), $specs);

            if (auth()->check() && in_array(auth()->user()?->role?->name, Role::$client_roles)) {
                $userCountry = self::query()
                    ->where('id', auth()->user()?->country_id)
                    ->orWhere('id', auth()->user()?->citizenship_id)
                    ->get();

                if ($userCountry->isNotEmpty()) {
                    $countries = $countries->merge($userCountry);
                }
            }
        }

        return self::getTranslatedContent($countries, session('locale'))->keyBy('name')->sortBy('name');
    }

    public function webinarGuestUsers()
    {
        return $this->hasMany(WebinarGuestUser::class);
    }

    public function universities()
    {
        return $this->hasMany(University::class);
    }

    public function appPaymentBanks()
    {
        return $this->hasMany(AppPaymentBank::class);
    }

    public function timezone()
    {
        return $this->belongsTo(Timezone::class);
    }

    public function campaignLeads()
    {
        return $this->hasMany(CampaignLead::class);
    }

    public function userCountries()
    {
        return $this->hasMany(User::class, 'country_id');
    }

    public function userCitizenships()
    {
        return $this->hasMany(User::class, 'citizenship_id');
    }

    public function companies()
    {
        return $this->hasMany(Company::class);
    }

    public function CompanyHoldersOwnerCountry()
    {
        return $this->hasMany(CompanyHoldersOwners::class, 'country_id');
    }

    public function CompanyHoldersOwnerCitizenship()
    {
        return $this->hasMany(CompanyHoldersOwners::class, 'citizenship_id');
    }

    public function careers()
    {
        return $this->hasMany(Career::class);
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public function institutionalContactRequests()
    {
        return $this->hasMany(InstitutionalContactRequest::class);
    }

    public function contactRequests()
    {
        return $this->hasMany(ContactRequest::class);
    }

    public function provinces(): HasMany
    {
        return $this->hasMany(Province::class);
    }

    public function paymentGatewayExceptions()
    {
        return $this->hasMany(PaymentGatewayException::class);
    }

    public function bankTransferSpecs()
    {
        return $this->hasOne(BankTransferSpecs::class);
    }

    public function riskLevels()
    {
        return $this->hasMany(CountryEntityRiskLevel::class);
    }

    public function getRiskStatusBadge($affiliate_website_id): string
    {
        $statusBudgeClass = '';

        $risk_level = $this->riskLevels->where('affiliate_website_id', $affiliate_website_id)->first();

        if ($risk_level) {
            $risk_level = $risk_level->risk_level;

            switch ($risk_level) {
                case '1':
                    $statusBudgeClass = 'badge-success';

                    break;
                case '2':
                    $statusBudgeClass = 'badge-info';

                    break;
                case '3':
                    $statusBudgeClass = 'badge-danger';

                    break;
                case '4':
                    $statusBudgeClass = 'badge-dark';

                    break;
            }
        }

        return $statusBudgeClass;
    }

    public function getRiskStatus($affiliate_website_id): string | null
    {
        return $this->riskLevels->where('affiliate_website_id', $affiliate_website_id)->first()?->getRiskLevel() ?? null;
    }
}
