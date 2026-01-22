<?php

namespace App\Http\Middleware;

use App\Helpers\CacheHelper;
use App\Models\Language;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;

class LocalizationRedirectIfNotEnabled
{
    public function handle(Request $request, Closure $next)
    {
        // Skip Livewire internal routes (upload-file, message, etc.)
        if ($request->is('livewire/*')) {
            return $next($request);
        }

        // What locale is the user trying to access? (/en/login -> en)
        $requestedLocale = $request->segment(1);

        // If first segment isn't a locale-like segment, just continue.
        // (optional safety: only process if it's one of config locales)
        $supportedLocales = array_keys(site_langs() ?? []);

        // Resolve the DEFAULT locale for this user (geo/site fallback)
        $defaultLangLocale = $this->resolveDefaultLocaleByEntity();

        // ignore if no language supported
        if (empty($supportedLocales)) {
            $this->setAppLocale($defaultLangLocale);

            return $next($request);
        }

        if ($requestedLocale && in_array($requestedLocale, $supportedLocales, true)) {
            $this->setAppLocale($requestedLocale);

            return $next($request);
        }

        // Determine if the requested locale is enabled for this user/site
        $isRequestedEnabled = in_array($requestedLocale, $supportedLocales, true);

        // If not enabled -> force redirect to default locale
        if (!$isRequestedEnabled) {
            // replace first segment with default locale, keep rest segments + query string
            $segments = $request->segments();

            array_unshift($segments, $defaultLangLocale);

            $newPath = implode('/', $segments);

            // Preserve query string
            $url = $request->getSchemeAndHttpHost() . '/' . $newPath;
            if ($request->getQueryString()) {
                $url .= '?' . $request->getQueryString();
            }

            return redirect()->to($url);
        }

        $this->setAppLocale($requestedLocale);

        return $next($request);
    }

    private function resolveDefaultLocaleByEntity(): string
    {
        // Start with session or app default
        $defaultLang = Session::get('locale', config('app.fallback_locale'));

        $location = geo_location();
        if ($location && isset($location->id)) {
            $currentSiteId = site_current()?->id ?? null;
            $locationId = $location->id;
            $cacheKey = "default_lang_country_{$locationId}_site_{$currentSiteId}";

            $enabledLang = (new CacheHelper())->remember(
                key: $cacheKey,
                callback: function () use ($locationId, $currentSiteId) {
                    return Language::query()
                        ->whereJsonContains('country_ids', ['all', $locationId])
                        ->whereJsonContains('websites', (string) $currentSiteId)
                        ->value('abbreviation');
                },
                tags: 'languages_cache',
                ttl: now()->addWeek()
            );

            if (!empty($enabledLang)) {
                $defaultLang = $enabledLang;
            }
        }

        return $defaultLang ?: 'en';
    }

    private function setAppLocale($locale): void
    {
        if (blank($locale)) {
            return;
        }

        Config::set('app.locale', $locale);

        app()->setLocale($locale);
    }
}
