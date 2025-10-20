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
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    private $countryId;

    public static function getRefererUrl($request)
    {
        $referrer = $request->old('referrer');

        if (empty($referrer)) {
            $referrer = $request->headers->get('referer');
        }

        if (!empty($referrer)) {
            $parse = parse_url($referrer);
            $websites = AffiliateWebsite::query()->pluck('name')->toArray();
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
    }

    public function boot()
    {
        if (is_local_env()) {
            Model::preventLazyLoading();
            Model::preventSilentlyDiscardingAttributes();
            Model::preventsAccessingMissingAttributes();
        }

        $this->countryId = 0;
        $location = location();

        if (isset($location) && array_key_exists('id', $location)) {
            $this->countryId = $location['id'];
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

        // PASS PRODUCT CATEGORIES TO THE HEADER TO DRAW MENU
        view()->composer([
            'templates.site.layout',
        ], function ($view) {
            $view->with($this->getEntities());
        });

        // PASS LEGAL DOCUMENTS TO THE FOOTER
        view()->composer([
            'templates.site.partials.open-account-confirmation',
            'templates.site.partials.open-account-confirmation-global',
            'templates.site.partials.open-account-confirmation-jsc',
            'templates.crm.partials.modals',
        ], function ($view) {
            $view->with($this->getLegalData());
        });

        // IF MOBILE MODE, HIDE ELEMENTS
        Blade::if('hideOnMobileMode', function () {
            return !has_mobile_token();
        });
    }

    public function getEntities()
    {
        $entitiesList = [];
        $siteCurrent = null;

        $currentWebsiteIso = site_current()?->iso;

        $currentRegulationEntity = RegulationEntity::query()
            ->translated()
            ->whereRelation('affiliateWebsite', 'iso', $currentWebsiteIso)
            ->first();

        $regulationEntities = RegulationEntity::query()
            ->translated()
            ->withWhereHas('affiliateWebsite')
            ->get();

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

    // get legal documents
    private function getLegalData()
    {
        $ingot_forms = [];

        $currentAffiliate = site_current();
        $currentAffiliateId = $currentAffiliate->id ?? null;
        $lang = locale();

        if ($currentAffiliateId) {
            $form_keys = [
                'pds',
                'tmd',
                'fsg',
                'terms-and-conditions',
                'privacy-policy',
                'client-agreement',
                'ib-agreement',
                'ib-rules-and-conditions',
                'client-service-agreement',
                'complaint-handling-policy',
                'best-execution-policy',
                'referral-agreement',
                'leverage-change-terms',
                'cost-per-acquisition-agreement',
                'addendum-to-the-ib-agreement',
                'acknowledgment',
                'jsc-legal-corporate-shared-docs',
                'risk-disclosure-notice',
                'summary-of-best-execution-policy',
                'summary-of-conflicts-of-interest-policy',
                'stop-out-five-percent',
                'client-referral-agreement-ae',
            ];

            $cacheKey = "legal_forms_aff_{$currentAffiliateId}_country_{$this->countryId}_lang_{$lang}";

            $cache = new CacheHelper();

            $ingot_forms = $cache->remember(
                key: $cacheKey,
                callback: function () use ($form_keys, $currentAffiliateId) {
                    return AccountForm::query()
                        ->translated()
                        ->whereIn('key', $form_keys)
                        ->where(function (Builder $query) use ($currentAffiliateId) {
                            $query->whereJsonContains('websites', ['all'])->orWhereJsonContains('websites', (string) $currentAffiliateId);
                        })
                        ->where(function (Builder $query) {
                            return $query->whereJsonContains('countries', ['all'])->orWhereJsonContains('countries', (string) $this->countryId);
                        })
                        ->get()
                        ->pluck('file', 'key')
                        ->toArray();
                },
                tags: 'legal_forms_cache',
                ttl: now()->addHours(24)
            );
        }

        return [
            'ingot_forms' => $ingot_forms,
        ];
    }
}
