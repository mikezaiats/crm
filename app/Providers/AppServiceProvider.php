<?php

namespace App\Providers;

use App\Exports\PDF\PDF;
use App\Exports\PDF\PDFFactory;
use App\Helpers\CacheHelper;
use App\Helpers\CustomUrlGenerator;
use App\Mail\SmtpApiTransport;
use App\Models\AccountForm;
use App\Models\AffiliateWebsite;
use App\Models\RegulationEntity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;

class AppServiceProvider extends ServiceProvider
{
    public static function getRefererUrl($request)
    {
        $referrer = $request->old('referrer');

        if (empty($referrer)) {
            $referrer = $request->headers->get('referer');
        }

        if (!empty($referrer)) {
            $parse = parse_url($referrer);
            $websites = Cache::remember('affiliate_website_names', now()->addMonth(), fn () => AffiliateWebsite::query()->pluck('name')->toArray());
        }

        return !empty($referrer) && $parse && in_array($parse['host'], $websites) ? $referrer : '';
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        if (is_local_env() && config('telescope.enabled') == true) {
            $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
            $this->app->register(TelescopeServiceProvider::class);
        }

        $this->app->singleton('url', function ($app) {
            return new CustomUrlGenerator(
                $app['router']->getRoutes(),
                $app['request'],
                $app['config']['app.asset_url']
            );
        });

        class_alias(\Mcamara\LaravelLocalization\Facades\LaravelLocalization::class, 'LaravelLocalization');
        class_alias(\Laravel\Socialite\Facades\Socialite::class, 'Socialite');
        class_alias(\App\Helpers\IngotHelper::class, 'IngotHelper');
        class_alias(\App\Helpers\ExchangeRateHelper::class, 'ExchangeRateHelper');
        class_alias(\App\Helpers\PlatformConfigurationsHelper::class, 'PlatformConfigHelper');
        class_alias(\App\Helpers\SiteLicenseHelper::class, 'SiteLicenseHelper');
        class_alias(\App\Helpers\ArrayStufZerosHelper::class, 'ArrayStufZerosHelper');
        class_alias(\App\Helpers\ArrayPaginationHelper::class, 'ArrayPaginationHelper');
        class_alias(\App\Helpers\LocationHelper::class, 'LocationHelper');
        class_alias(\Barryvdh\DomPDF\Facade\Pdf::class, 'DomPDF');
        class_alias(\Intervention\Image\Laravel\Facades\Image::class, 'Image');
        class_alias(\Mews\Captcha\Facades\Captcha::class, 'Captcha');
        class_alias(\Maatwebsite\Excel\Facades\Excel::class, 'Excel');
    }

    public function boot()
    {
        if (is_local_env()) {
            Model::preventLazyLoading();
            Model::preventSilentlyDiscardingAttributes();
            Model::preventsAccessingMissingAttributes();
        }

        Mail::extend('smtp_api', function (array $config = []) {
            return resolve(SmtpApiTransport::class);
        });

        $this->app->singleton(PDF::class, function () {
            return PDFFactory::make(config('pdf-package') ?? 'mpdf');
        });

        Validator::extend('alpha_spaces', function ($attribute, $value) {
            return preg_match('/^[\pL\s]+$/u', $value);
        });

        view()->composer([
            'templates.site.layout',
        ], function ($view) {
            $view->with($this->getEntities());
        });

        view()->composer([
            'templates.crm.partials.modals',
        ], function ($view) {
            $view->with($this->getLegalData());
        });

        RateLimiter::for('api', function (Request $request) {
            if (in_array(server_ip_address(), config('app.whitelist_api_ips'))) {
                return Limit::none()->by(server_ip_address());
            }

            if (in_array(remote_ip_address(), config('app.whitelist_api_ips'))) {
                return Limit::none()->by(remote_ip_address());
            }

            if (in_array(ip_address(), config('app.whitelist_api_ips'))) {
                return Limit::none()->by(ip_address());
            }

            return Limit::perMinute(120)->by($request->user()?->id ?: ip_address());
        });

        Blade::if('hideOnMobileMode', function () {
            return !has_mobile_token();
        });
    }

    private function isReferralSignUp(): bool
    {
        return !empty(request()->route('token'))
            || !empty(request()->query('token'))
            || !empty(request()->cookie('reg_referral'));
    }

    private function getEntities()
    {
        $entitiesList = [];
        $siteCurrent = null;

        if ($this->isReferralSignUp()) {
            return [
                'entitiesList' => $entitiesList,
                'siteCurrent' => $siteCurrent,
            ];
        }

        $currentWebsiteIso = site_current()?->iso;
        $locale = app()->getLocale();

        $currentRegulationEntity = Cache::remember(
            "current_regulation_entity_{$currentWebsiteIso}_{$locale}",
            now()->addHour(),
            fn () => RegulationEntity::query()
                ->translated()
                ->whereRelation('affiliateWebsite', 'iso', $currentWebsiteIso)
                ->first()
        );

        $regulationEntities = Cache::remember(
            "all_regulation_entities_{$locale}",
            now()->addHour(),
            fn () => RegulationEntity::query()
                ->translated()
                ->withWhereHas('affiliateWebsite')
                ->get()
        );

        foreach ($regulationEntities as $entity) {
            $entityAffiliateWebsite = $entity->affiliateWebsite;
            $websiteIso = $entityAffiliateWebsite->iso;

            // Extract and filter aliases, including potential null values.
            $aliases = array_filter(
                array_merge(
                    [$entityAffiliateWebsite->name, $entityAffiliateWebsite->crm_name, $entityAffiliateWebsite->site_name],
                    $entityAffiliateWebsite->aliases ?? []
                )
            );

            // Check if the current host matches one of the entity's aliases.
            if (in_array(host_name(), $aliases, true)) {
                $siteCurrent = $entity->name;
            }

            // Generate the entity URL.
            $entityUrl = http_host_name($entityAffiliateWebsite->name);

            // Append the current request query string to the entity URL if it exists.
            $queryString = request()->getQueryString();
            if ($queryString) {
                $entityUrl .= '?' . $queryString;
            }

            // Add the entity name and its URL to the list
            if (in_array($websiteIso, $currentRegulationEntity->allowed_entities ?? [])) {
                $entitiesList[$entity->name] = $entityUrl;
            }
        }

        return [
            'entitiesList' => $entitiesList,
            'siteCurrent' => $siteCurrent,
        ];
    }

    private function getLegalData(): array
    {
        $ingotForms = $formKeys = [];

        $user = auth()->user();

        if (!$user?->can('access-user-account')) {
            return ['ingot_forms' => $ingotForms];
        }

        $lang = locale();
        $siteId = $user->application?->affiliate_website_id ?? site_current()?->id ?? 0;

        if (!$siteId) {
            return ['ingot_forms' => $ingotForms];
        }

        $countryId = $user->country_id ?? 0;
        $hasStepCompleted = $user->can('complete-step-two-form') ? 1 : 0;

        // Flags that change the result
        $secureStart = ($hasStepCompleted && $user->application?->isEligibleForSecureStart()) ? 1 : 0;
        $isAe = ($hasStepCompleted && $user->application?->isEligibleForIngotAe()) ? 1 : 0;

        if ($hasStepCompleted) {
            $formKeys = [
                // shared with all
                'privacy-policy',
                'terms-and-conditions',
                'best-execution-policy',
                'complaint-handling-policy',
                'client-service-agreement',
                // Referral clients
                'referral-agreement',
                // IB clients
                'ib-agreement',
                // CPA clients
                'cost-per-acquisition-agreement',
                // JSC additional forms
                'financial-brokerage-agreement-for-foreign-exchanges',
                'annex-1-online-trading-agreement',
                'annex-2-smart-applications-usage-agreement',
                'annex-3-fees',
                'annex-no-4-client-right-to-submit-a-complaint',
                'annex-no-5-prohibited-activities-and-practices',
                'limited-power-of-attorney',
                'risk-warning-disclosure',
                'guiding-bulletin',
                'refund-policy',
                'deposit-and-withdrawal-policy',
                'website-acceptable-use-policy',
                'swap-free-account-terms-and-conditions',
                'complaint-management-policy',
                'stock-etf-s-and-spot-indices-terms-and-conditions',
                'order-execution-policy',
                'dynamic-leverage-terms-and-conditions',
                // others
                'pds',
                'tmd',
                'fsg',
                'client-agreement',
                'ib-rules-and-conditions',
                'leverage-change-terms',
                'addendum-to-the-ib-agreement',
                'risk-disclosure-notice',
                'summary-of-best-execution-policy',
                'summary-of-conflicts-of-interest-policy',
            ];

            if ($secureStart) {
                $formKeys[] = 'secure-start-by-ingot';
            }

            if ($isAe) {
                $formKeys[] = 'client-referral-agreement-ae';
            }
        }

        // Always included
        $formKeys[] = 'stop-out-five-percent';

        $formKeys = array_unique($formKeys);

        $cacheKey = 'lf:' . substr(hash('sha256', implode('|', [
            $siteId, $countryId, $lang, $hasStepCompleted, $secureStart, $isAe
        ])), 0, 42);

        if ($user?->application?->isEligibleForGlobalCampaign()) {
            $formKeys = array_merge($formKeys, [
                'global-ramadan-campaign-agreement-2026',
                'global-ramadan-campaign-agreement-2026-2',
            ]);

            $cacheKey .= '_global_ramadan_campaign';
        }

        if ($user?->application?->isQuestionsScore()) {
            $formKeys = ['risk-warning-cyprus'];
            $cacheKey .= '_risk_warning_cyprus';
        }

        $ingotForms = app(CacheHelper::class)->remember(
            key: $cacheKey,
            callback: function () use ($formKeys, $siteId, $countryId, $lang) {
                return AccountForm::query()
                    ->select(['fields', 'key', 'name', 'file'])
                    ->translated(locale: $lang)
                    ->whereIn('key', $formKeys)
                    ->where(function (Builder $query) use ($siteId) {
                        $query->whereJsonContains('websites', ['all'])
                            ->orWhereJsonContains('websites', (string) $siteId);
                    })
                    ->where(function (Builder $query) use ($countryId) {
                        $query->whereJsonContains('countries', ['all'])
                            ->orWhereJsonContains('countries', (string) $countryId);
                    })
                    ->get()
                    ->mapWithKeys(function ($item) {
                        return [
                            $item['key'] => [
                                'name' => $item->name,
                                'path' => asset('storage/account-forms/' . $item->file),
                            ],
                        ];
                    })
                    ->toArray();
            },
            tags: 'legal_forms_cache',
            ttl: now()->addWeek()
        );

        return [
            'ingot_forms' => $ingotForms,
        ];
    }
}
