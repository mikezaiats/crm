<?php

namespace App\Http\Middleware;

use App\Models\Language;
use Closure;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Session;

class SetLocale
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
            $location = location();

            if (isset($location) && array_key_exists('id', $location)) {
                $defaultLang = Language::getData(new Language(), [
                    'where_json_contains' => ['country_ids' => ['all', $location['id']]],
                    'select_arr' => ['abbreviation'],
                ])->pluck('abbreviation')->first();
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
