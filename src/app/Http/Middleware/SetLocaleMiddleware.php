<?php

namespace App\Http\Middleware;

use App\Models\Language;
use Closure;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Session;

class SetLocaleMiddleware
{
    /**
     * This function to set the default UI language for the website
     * either you by country or config
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (!is_local_env()) {
            abort_if(!array_key_exists((string) Lang::locale(), (array) site_langs()), 404);
        }

        if (!Session::has('locale')) {
            $defaultLang = null;

            // check if the language set by country
            $location = geo_location();
            if ($location && isset($location->id)) {
                $currentSiteId = site_current()?->id ?? null;
                $geoCacheKey = "lang_country_{$location->id}_site_{$currentSiteId}";

                $defaultLang = Cache::remember($geoCacheKey, now()->addMonth(), function () use ($location) {
                    return Language::getData(new Language(), [
                        'where_json_contains' => ['country_ids' => ['all', $location->id]],
                        'select_arr' => ['abbreviation'],
                    ])->value('abbreviation');
                });
            }

            // check if the language set by config
            if (!$defaultLang) {
                $siteLangConfig = site_config('site_lang');
                if ($siteLangConfig) {
                    $defaultLang = $siteLangConfig;
                }
            }

            // if the language set, apply
            if ($defaultLang) {
                Session::put('locale', $defaultLang);
            }
        }

        return $next($request);
    }
}
