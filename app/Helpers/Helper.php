<?php

use App\Models\User;
use App\Models\Country;
use Illuminate\Support\Facades\Log;
use App\Models\Language;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use App\Helpers\LocationHelper;
use App\Models\AffiliateWebsite;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use App\Enums\UserPreferencesKeysEnum;
use App\Models\AffiliateWebsiteConfig;
use App\Models\CommissionSystemConfig;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Auth\Authenticatable;
use App\Models\AffiliateWebsiteTranslatableConfig;
use Illuminate\Contracts\View\Factory as ViewFactory;
use App\Repositories\Interfaces\LanguageRepositoryInterface;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Repositories\Interfaces\UserPreferenceRepositoryInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile as SymfonyUploadedFile;
use hisorange\BrowserDetect\Parser as Browser;

if (!function_exists('arrays_are_equal')) {
    function arrays_are_equal($array1, $array2)
    {
        array_multisort($array1);
        array_multisort($array2);

        return (serialize($array1) === serialize($array2));
    }
}

if (!function_exists('array_keys_exists')) {
    function array_keys_exists(array $needle, array $haystacks)
    {
        foreach ($needle as $item) {
            if (array_key_exists($item, $haystacks)) {
                return true;
            }
        }

        return false;
    }
}

if (!function_exists('array_key_index')) {
    function array_key_index($needle, array $haystack)
    {
        if (($key = array_search($needle, $haystack)) !== false) {
            return $key;
        }
    }
}

if (!function_exists('mysql_escape')) {
    function mysql_escape($inp)
    {
        if (is_array($inp)) {
            return array_map(__METHOD__, $inp);
        }

        if (!empty($inp) && is_string($inp)) {
            return str_replace(['\\', "\0", "\n", "\r", "'", '"', "\x1a"], ['\\\\', '\\0', '\\n', '\\r', "\\'", '\\"', '\\Z'], $inp);
        }

        return $inp;
    }
}

if (!function_exists('asset_local')) {
    function asset_local($path, $root = null): mixed
    {
        if ($root === null) {
            $root = http_host_name();
        }

        return app('url')->assetFrom($root, $path);
    }
}

if (!function_exists('file_upload')) {
    function file_upload(string $pathPrefix, UploadedFile $file): ?string
    {
        $pathPrefix = trim($pathPrefix, '/');

        /**
         * @param $file
         * @param $pathPrefix
         * @return string
         * when app run on local env
         */
        $callLocalStorage = function ($file, $pathPrefix) {
            $file_name = $file->hashName();
            $pathPrefix = trim($pathPrefix, '/') . '/';
            $file->move(public_path($pathPrefix), $file_name);

            return $file_name;
        };

        /**
         * @param $file
         * @param $pathPrefix
         * @return string|null
         * when app run on production env
         */
        $callProductionStorage = function ($file, $pathPrefix) {
            $name = $file->hashName();
            $filePath = trim($pathPrefix, '/') . '/' . $name;

            Storage::put($filePath, fopen($file->getRealPath(), 'r+'));

            return $name;
        };

        if (config('filesystems.default') == 's3') {
            return $callProductionStorage($file, $pathPrefix);
        }

        return $callLocalStorage($file, $pathPrefix);
    }
}

if (!function_exists('string_mask')) {
    function string_mask(?string $text, $delimiter = '*'): string
    {
        if (is_null($text)) {
            return '';
        }

        // Remove all spaces from the text
        $text = str_replace(' ', '', $text);

        // Check if the provided text is not empty
        if (!empty($text)) {
            // Replace special characters like '#', '!', '@', '$', '%', etc. with '*'
            $specialCharacters = ['#', '!', '@', '$', '%'];
            $text = str_replace($specialCharacters, $delimiter, $text);

            // Replace characters with '*' except the first and last two characters
            $text = preg_replace('/(?!^.?)[0-9A-Za-z@-](?!(.){0,2}$)/', $delimiter, $text);
        }

        // Return the masked text or the original text if empty
        return $text;
    }
}

if (!function_exists('append_attributes')) {
    function append_attributes($obj, $extra = [])
    {
        if (!empty($obj)) {
            foreach ($extra as $key => $value) {
                $obj->$key = $value;
            }
        }

        return $obj;
    }
}

if (!function_exists('random_password')) {
    function random_password($length = 8)
    {
        // Define the characters we're going to use to generate the password
        $uppercaseLetters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lowercaseLetters = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $specialChars = '!@#$?';

        // Combine all the characters together
        $allChars = $uppercaseLetters . $lowercaseLetters . $numbers . $specialChars;

        // String to hold our generated password
        $password = '';

        // Ensure we have at least one character from each group by picking one at random
        $password .= $uppercaseLetters[random_int(0, strlen($uppercaseLetters) - 1)];
        $password .= $lowercaseLetters[random_int(0, strlen($lowercaseLetters) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];
        $password .= $specialChars[random_int(0, strlen($specialChars) - 1)];

        // Fill the rest of the length with random choices from all characters
        for ($i = strlen($password); $i < $length; $i++) {
            $password .= $allChars[random_int(0, strlen($allChars) - 1)];
        }

        // Shuffle the password to ensure it's random
        return str_shuffle($password);
    }
}

if (!function_exists('site_config')) {
    function site_config($key = null, $affiliateName = null)
    {
        if (!$affiliateName) {
            $affiliateName = host_name();
        }

        $affiliateName = str_ireplace(['http://', 'https://'], '', $affiliateName);

        return AffiliateWebsiteConfig::getCurrentAffiliateConfig($key, $affiliateName);
    }
}

if (!function_exists('trans_config')) {
    function trans_config($key = null, $affiliateName = null, $lang = null)
    {
        if (!$affiliateName) {
            $affiliateName = host_name();
        }

        $affiliateName = str_ireplace(['http://', 'https://'], '', $affiliateName);

        return AffiliateWebsiteTranslatableConfig::getCurrentAffiliateConfig($key, $affiliateName, $lang);
    }
}

if (!function_exists('affiliate_config_key')) {
    function affiliate_config_key(string $key, string|null $iso)
    {
        if (blank($iso)) {
            $affiliate = site_current();
            $iso = $affiliate?->iso ?? 'global';
        }

        $value = AffiliateWebsiteConfig::getAffiliateWebsiteConfigValue($key, $iso);

        if (is_string($value)) {
            $lowered = strtolower(trim($value));

            if (in_array($lowered, ['true', 'yes', 'on', '1'], true)) {
                return true;
            }

            if (in_array($lowered, ['false', 'no', 'off', '0'], true)) {
                return false;
            }
        }

        return $value;
    }
}

if (!function_exists('source_host')) {
    function source_host($host = null)
    {
        // Retrieve the default affiliate website name if no host is provided
        if (is_null($host)) {
            if (app()->runningInConsole()) {
                $host = AffiliateWebsite::getDefaultAffiliateWebsiteName();
            } else {
                $host = request()->getHost();
            }
        }

        // Remove any existing protocol (http or https) from the host
        $host = str_ireplace(['http://', 'https://'], '', $host);

        // Determine the protocol based on the application's HTTPS status
        $protocol = config('app.https_status') ? 'https' : 'http';

        // Construct and return the full URL
        return $protocol . '://' . $host;
    }
}

if (!function_exists('text_align')) {
    function text_align($lang = null)
    {
        if (!$lang) {
            $lang = locale();
        }

        $langDirection = direction($lang);

        if ($langDirection == 'ltr') {
            return 'left';
        } else {
            return 'right';
        }
    }
}

if (!function_exists('site_current')) {
    function site_current()
    {
        $affiliateName = host_name();
        $affiliateName = str_ireplace(['http://', 'https://'], '', $affiliateName);

        return AffiliateWebsite::getCurrentAffiliate($affiliateName);
    }
}

if (!function_exists('direction')) {
    function direction($abbreviation = null)
    {
        if (!$abbreviation) {
            $abbreviation = locale();
        }

        return resolve(LanguageRepositoryInterface::class)->getDirectionByAbbreviation($abbreviation);
    }
}

if (!function_exists('report_error')) {
    function report_error(array $data = [], ?Throwable $exception = null): void
    {
        // hasUser() checks if the user is already resolved — no DB query, no exception
        $user = auth()->hasUser() ? auth()->user() : null;

        $context = [
            'user_id' => $data['user_id'] ?? $user?->id,
            'application_id' => $data['application_id'] ?? $user?->application_id,
            'ip_address' => $data['ip_address'] ?? ip_address(),
            'url' => $data['url'] ?? request()?->fullUrl(),
            'request' => $data['request'] ?? request()?->except(['password', 'password_confirmation', 'token']),
            'table_name' => $data['table_name'] ?? null,
            'debug' => $data['debug'] ?? null,
            'exception' => $exception,
        ];

        $message = $data['error'] ?? $exception?->getMessage() ?? 'Unknown error';

        // rescue() silently handles failures — prevents cascading when log targets are also down
        rescue(fn () => Log::channel('errors')->error($message, $context));
    }
}

if (!function_exists('report_trace')) {
    /**
     * Log a trace message to the errors channel (Graylog + file) at info level.
     *
     * @param array{message?: string, user_id?: int, application_id?: int, ip_address?: string, url?: string, debug?: mixed} $data
     */
    function report_trace(string $message, array $data = []): void
    {
        $user = auth()->hasUser() ? auth()->user() : null;

        $context = [
            'user_id' => $data['user_id'] ?? $user?->id,
            'application_id' => $data['application_id'] ?? $user?->application_id,
            'ip_address' => $data['ip_address'] ?? ip_address(),
            'url' => $data['url'] ?? request()?->fullUrl(),
            'debug' => $data['debug'] ?? null,
        ];

        rescue(fn () => Log::channel('errors')->info($message, $context));
    }
}

if (!function_exists('layout')) {
    function layout($view = null, $data = [], $mergeData = [])
    {
        $factory = app(ViewFactory::class);

        if (func_num_args() === 0) {
            return $factory;
        }

        $entityIsoCode = AffiliateWebsite::query()->where(function ($query) {
            $query->where('name', host_name())->orWhereJsonContains('aliases', host_name());
        })->pluck('iso')->first();

        if (is_local_env() && !$entityIsoCode) {
            $entityIsoCode = 'global';
        }

        $viewPath = implode('/', array_filter(['templates/site/' . $entityIsoCode, $view]));

        if (!$factory->exists($viewPath)) {
            abort(404);
        }

        return $factory->make($viewPath, $data, $mergeData);
    }
}

if (!function_exists('array_to_string')) {
    function array_to_string($array, $delimiter = '/')
    {
        return implode($delimiter, array_filter($array));
    }
}

if (!function_exists('is_valid_date')) {
    function is_valid_date($date, $format = 'Y-m-d')
    {
        $d = DateTime::createFromFormat($format, $date);

        // The Y ( 4 digits year ) returns TRUE for any integer with any number of digits so changing the comparison from == to === fixes the issue.
        return $d && $d->format($format) === $date;
    }
}

if (!function_exists('locale')) {
    function locale()
    {
        return app()->getLocale() ?? 'en';
    }
}

if (!function_exists('supported_locales')) {
    function supported_locales()
    {
        $result = [];

        $supportedLocales = LaravelLocalization::getSupportedLocales();

        $defaultLang = config('app.fallback_locale');
        $locales = array_keys(config('laravellocalization.supportedLocales'));
        array_unshift($locales, $defaultLang);

        if (!empty($supportedLocales)) {
            foreach ($supportedLocales as $abbreviation => $lang) {
                $path = resource_path('lang/' . $abbreviation);
                if (file_exists($path) && in_array($abbreviation, $locales)) {
                    $result[$abbreviation] = $lang;
                }
            }
        }

        return $result;
    }
}

if (!function_exists('site_langs')) {
    function site_langs()
    {
        $locales = supported_locales();
        $abbreviations = array_keys($locales);
        $currentSiteId = site_current()?->id ?? null;
        $cacheKey = "lang_country_site_{$currentSiteId}";

        return Cache::remember($cacheKey, now()->addWeek(), function () use ($abbreviations) {
            return Language::getTranslatedContent(Language::getData(new Language(), [
                'where_in_arr' => ['abbreviation' => $abbreviations],
                'with_relations' => ['translations'],
            ]), session('locale'))->pluck('name', 'abbreviation')->toArray();
        });
    }
}

if (!function_exists('host_name')) {
    function host_name()
    {
        return request()->getHost();
    }
}

if (!function_exists('http_host_name')) {
    function http_host_name($host = null, $path = null)
    {
        if (!$host) {
            $host = request()->getHost();
        }

        $http = config('app.https_status') ? 'https' : 'http';

        return $http . '://' . $host . $path;
    }
}

if (!function_exists('is_json')) {
    function is_json($string)
    {
        if (is_array($string)) {
            return false;
        }

        json_decode($string);

        return json_last_error() === JSON_ERROR_NONE;
    }
}

if (!function_exists('implode_recursive')) {
    function implode_recursive(string $separator, array $array): string
    {
        $string = '';
        foreach ($array as $i => $a) {
            if (is_array($a)) {
                $string .= implode_recursive($separator, $a);
            } else {
                $string .= $a;
                if ($i < count($array) - 1) {
                    $string .= $separator;
                }
            }
        }

        return $string;
    }
}

if (!function_exists('collapsed_filter')) {
    function collapsed_filter()
    {
        foreach (app()->request->all() as $k => $r) {
            if ($r != null && $k != 'page') {
                return 'show';
            }
        }
    }
}

if (!function_exists('generate_qr')) {
    function generate_qr($data, $size = 400)
    {
        return 'https://api.qrserver.com/v1/create-qr-code/?size=' . $size . 'x' . $size . '&data=' . $data;
    }
}

if (!function_exists('is_local_env')) {
    function is_local_env()
    {
        return !in_array(config('app.env'), ['production', 'prod', 'pre-prod', 'stg-prod']);
    }
}

if (!function_exists('generate_string_key')) {
    function generate_string_key($string, $prefix = null)
    {
        $string = preg_replace('/[^a-zA-Z0-9_]/', '_', $string);
        $string = strtolower($string);

        return !blank($prefix) ? ($prefix . '_' . $string) : $string;
    }
}

if (!function_exists('convert_to_e164')) {
    function convert_to_e164($phoneNumber)
    {
        // Remove any non-digit characters except the leading +
        $phoneNumber = preg_replace('/[^0-9+]/', '', $phoneNumber);

        // If the number starts with 00, replace it with +
        if (preg_match('/^00/', $phoneNumber)) {
            $phoneNumber = preg_replace('/^00/', '+', $phoneNumber);
        }

        // If the number doesn't start with a +, prepend it
        if (!preg_match('/^\+/', $phoneNumber)) {
            $phoneNumber = '+' . $phoneNumber;
        }

        // Ensure the number is now in E.164 format
        if (preg_match('/^\+[1-9]\d{1,14}$/', $phoneNumber)) {
            $phoneNumber = $phoneNumber;
        }

        return $phoneNumber;
    }
}

if (!function_exists('convert_to_e164_with_prefix')) {
    function convert_to_e164_with_prefix($phoneNumber)
    {
        // Remove any non-digit characters
        $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);

        // If the number doesn't start with a 00, prepend it
        if (!preg_match('/^00/', $phoneNumber)) {
            $phoneNumber = '00' . $phoneNumber;
        }

        // Ensure the number is now in E.164 format
        if (preg_match('/^\+[1-9]\d{1,14}$/', $phoneNumber)) {
            $phoneNumber = $phoneNumber;
        }

        return $phoneNumber;
    }
}

if (!function_exists('convert_to_e164_with_hyphen')) {
    function convert_to_e164_with_hyphen($phoneNumber, $postCode)
    {
        // If the number starts with 00, replace it with +
        if (preg_match('/^00/', $postCode)) {
            $postCode = preg_replace('/^00/', '+', $postCode);
        }

        // If the number doesn't start with a +, prepend it
        if (!preg_match('/^\+/', $postCode)) {
            $postCode = '+' . $postCode;
        }

        $phoneNumber = ltrim($phoneNumber, '0');

        // Ensure the number is now in E.164 format
        if (preg_match('/^\+[1-9]\d{1,14}$/', $phoneNumber)) {
            $phoneNumber = $phoneNumber;
        }

        return $postCode.'-'.$phoneNumber;
    }
}

if (!function_exists('current_route')) {
    function current_route()
    {
        return route(Route::currentRouteName());
    }
}

if (!function_exists('commission_system_config')) {
    function commission_system_config($key = null)
    {
        if ($key) {
            return (int) CommissionSystemConfig::query()
                ->where('key', $key)
                ->first('value')
                ?->toArray()['value'] ?? null;
        }
    }
}

if (!function_exists('store_temp_file')) {
    function store_temp_file(UploadedFile|string $file, string $path, string $name, ?string $disk = null): bool|string
    {
        $symfonyFile = new SymfonyUploadedFile(
            $file,
            basename($name),
            mime_content_type($file),
            UPLOAD_ERR_OK,
            true
        );

        $fileUpload = new UploadedFile(
            $symfonyFile->getPathname(),
            $symfonyFile->getClientOriginalName(),
            $symfonyFile->getClientMimeType(),
            $symfonyFile->getError(),
            true
        );

        return file_upload(
            $path,
            $fileUpload
        );
    }
}

if (!function_exists('user_preferences')) {
    /**
     * Get current authenticated user preferences .
     *
     * @param UserPreferencesKeysEnum|null $key
     * @param Authenticatable|User|null $user
     * @return array|mixed|null
     */
    function user_preferences(?UserPreferencesKeysEnum $key = null, User|Authenticatable|null $user = null): mixed
    {
        if (is_null($user)) {
            $user = auth()->user();
        }

        if (!$user) {
            return null;
        }

        $userPreferences = resolve(UserPreferenceRepositoryInterface::class)->getPreferencesByUser($user);

        if (!is_null($key)) {
            $value = data_get($userPreferences, $key->value);

            if (in_array($value, ['true', 'yes', '1'])) {
                return true;
            }

            if (in_array($value, ['false', 'no', '0'])) {
                return false;
            }

            return $value;
        }

        return $userPreferences;
    }
}

if (!function_exists('get_blade_based_on_entity_iso')) {
    function get_blade_based_on_entity_iso($path, $iso = 'global')
    {
        $allowed_iso = ['global', 'jo', 'au', 'africa'];

        if (!in_array($iso, $allowed_iso)) {
            $iso = 'global';
        }

        return $path . '_' . $iso;
    }
}

if (!function_exists('number_formatter')) {
    function number_formatter($amount, $code = 'USD')
    {
        $formatter = new NumberFormatter('en_US', NumberFormatter::CURRENCY);
        $formatter->setTextAttribute(NumberFormatter::CURRENCY_CODE, $code);
        $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, 2);

        return $formatter->formatCurrency($amount, $code);
    }
}

if (!function_exists('utm_cookie_data')) {
    function utm_cookie_data(): ?string
    {
        if (!request()->hasCookie('ingot_utm_data')) {
            return null;
        }

        return request()->cookie('ingot_utm_data');
    }
}

if (!function_exists('generate_unique_token')) {
    function generate_unique_token(): ?string
    {
        return hash('sha256', uniqid('', true));
    }
}

if (!function_exists('render_nested_array_table')) {
    function render_nested_array_table($data)
    {
        $html = '<table class="table table-bordered">';
        foreach ($data as $key => $value) {
            $html .= '<tr>';
            $html .= '<th>' . $key . '</th>';
            $html .= '<td>';
            if (is_array($value)) {
                $html .= render_nested_array_table($value);
            } else {
                $html .= $value ?? 'NULL';
            }
            $html .= '</td>';
            $html .= '</tr>';
        }
        $html .= '</table>';

        return $html;
    }
}

if (!function_exists('render_view_as_html')) {
    function render_view_as_html($path, $params): string
    {
        return html_entity_decode(view($path, $params));
    }
}

if (!function_exists('rip_tags')) {
    function rip_tags($string)
    {
        // Remove HTML tags
        $string = strip_tags($string);

        // Decode HTML entities
        $string = html_entity_decode($string, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Remove control characters
        $string = str_replace(["\r", "\n", "\t", '&nbsp;', ' '], ' ', $string);

        // Remove multiple spaces
        $string = trim(preg_replace('/\s+/', ' ', $string));

        return $string;
    }
}

if (!function_exists('recursive_array_list_print')) {
    function recursive_array_list_print($array)
    {
        $html = null;

        if (is_array($array) && count($array) > 0) {
            $html = '<ul class="list-group list-group-flush">';
        }

        foreach ($array as $key => $value) {
            $html .= '<li class="list-group-item">';
            if (is_array($value)) {
                $randomKey = Str::random(10);

                $html .= '<a class="collapsed " data-toggle="collapse" href="#collapse' . $randomKey . '" role="button" aria-expanded="false" aria-controls="collapse' . $randomKey . '">+ ' . $key . '</a>';
                $html .= '<div class="collapse" id="collapse' . $randomKey . '">';
                $html .= recursive_array_list_print($value);
                $html .= '</div>';
            } else {
                $html .= $key . ' => ' . ($value ?? 'null');
            }
            $html .= '</li>';
        }

        if (is_array($array) && count($array) > 0) {
            $html .= '</ul>';
        }

        return $html;
    }
}

if (!function_exists('logo_theme')) {
    function logo_theme(): string
    {
        $site_logo = asset_local('/templates/pub/imgs/dark-logo.png');
        if ($user = auth()->user()) {
            $theme_mode = $user->getUserThemeMode();
            if ($theme_mode == 'dark') {
                $site_logo = asset_local('/templates/pub/imgs/light-logo.png');
            }
        }

        return $site_logo;
    }
}

if (!function_exists('public_asset_url')) {
    function public_asset_url($path, $host = null): string
    {
        $host = source_host($host);

        $query = http_build_query([
            'f' => $path,
        ]);

        return  urldecode("{$host}/media-assets?{$query}");
    }
}

if (!function_exists('has_mobile_token')) {
    function has_mobile_token(): bool
    {
        if (!auth()->check()) {
            return false;
        }

        return session('hasMobileToken') == true;
    }
}

if (!function_exists('has_mobile_eligibility')) {
    function has_mobile_eligibility(): bool
    {
        if (!auth()->check()) {
            return false;
        }

        return has_mobile_token() || auth()->user()?->isMobileReferral();
    }
}

if (!function_exists('is_mobile_user')) {
    function is_mobile_user(): bool
    {
        return session('hasMobileToken') == true || is_mobile_browser();
    }
}

if (!function_exists('is_mobile_browser')) {
    function is_mobile_browser(): bool
    {
        return  Browser::isMobile();
    }
}

if (!function_exists('generate_convrs_url')) {
    function generate_convrs_url($user)
    {
        $query = http_build_query(array_filter([
            'phone' => convert_to_e164($user->phone),
            'email' => $user->email,
            'firstname' => $user->first_name,
            'lastname' => $user->last_name,
        ]));

        return 'https://app.conv.rs/ol/?' . $query;
    }
}

if (!function_exists('server_ip_address')) {
    function server_ip_address()
    {
        return request()->server->get('SERVER_ADDR') ?? null;
    }
}

if (!function_exists('remote_ip_address')) {
    function remote_ip_address(): string|false
    {
        $server = request()->server;

        $ipWithPort = $server?->get('HTTP_X_FORWARDED_FOR') ?? $server?->get('REMOTE_ADDR');

        // Testing override - remove or comment out in production
        // $ipWithPort = "12.241.36.155, 172.68.195.236";

        if (!empty($ipWithPort)) {
            // Take the first IP if there are multiple forwarded IPs
            $ipAddress = explode(',', (string) $ipWithPort)[0];

            // Remove any port number if present (e.g., "192.168.1.1:8080")
            $ipAddress = strtok($ipAddress, ':');

            return trim($ipAddress);
        }

        return false;
    }
}

if (!function_exists('ip_address')) {
    function ip_address(bool $allowPrivate = true): ?string
    {
        $request = request();
        $ip = null;

        // Validation flags
        $flags = FILTER_FLAG_IPV4 | FILTER_FLAG_IPV6;
        if (!$allowPrivate) {
            $flags |= FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE;
        }

        // Small normalizer (inline)
        $normalize = function (?string $value): ?string {
            if (!$value) {
                return null;
            }
            $value = trim($value);
            if (str_starts_with($value, '::ffff:')) {
                $value = substr($value, 7);
            }

            return $value ?: null;
        };

        // Cloudflare
        $cfIp = $normalize($request->header('CF-Connecting-IP'));
        if ($cfIp && filter_var($cfIp, FILTER_VALIDATE_IP, $flags)) {
            return $cfIp;
        }

        // X-Forwarded-For (only if trusted proxy)
        if ($request->isFromTrustedProxy()) {
            $xff = $request->header('X-Forwarded-For');
            if ($xff) {
                foreach (explode(',', $xff) as $candidate) {
                    $candidate = $normalize($candidate);
                    if ($candidate && filter_var($candidate, FILTER_VALIDATE_IP, $flags)) {
                        return $candidate;
                    }
                }
            }
        }

        // Laravel resolved
        $ip = $normalize($request->ip());
        if ($ip && filter_var($ip, FILTER_VALIDATE_IP, $flags)) {
            // If it's not localhost, it's a valid client IP
            if (!in_array($ip, ['127.0.0.1', '::1'], true)) {
                return $ip;
            }
        }

        // Try server interface address from PHP server vars
        $serverIp = $normalize($_SERVER['SERVER_ADDR'] ?? $_SERVER['LOCAL_ADDR'] ?? null);
        if ($serverIp && filter_var($serverIp, FILTER_VALIDATE_IP, $flags)) {
            return $serverIp;
        }

        // Last fallback: resolve hostname
        $hostIp = $normalize(gethostbyname(gethostname()));
        if ($hostIp && filter_var($hostIp, FILTER_VALIDATE_IP, $flags)) {
            return $hostIp;
        }

        return null;
    }
}

if (!function_exists('geo_location')) {
    function geo_location($ip_address = null)
    {
        if (!$ip_address) {
            $ip_address = ip_address();
        }

        $location = LocationHelper::getLocation($ip_address);

        if ($location && isset($location->country_code2)) {
            $cacheKey = 'geo_country_' . strtolower($location->country_code2);
            $country = Cache::remember($cacheKey, now()->addDay(), function () use ($location) {
                return (object) Country::query()
                    ->where('country_code', $location->country_code2)
                    ->first(['id', 'timezone_id', 'country_code', 'nationality'])
                    ?->toArray();
            });

            $location = append_attributes($country, $location);
        }

        return  $location;
    }
}

if (!function_exists('normalize_string')) {
    function normalize_string($string): string
    {
        // 1. Normalize unicode characters (turn Cyrillic lookalikes → Latin)
        $email = Normalizer::normalize($string, Normalizer::FORM_C);

        // 2. Replace common lookalike characters manually
        $lookalikes = [
            'а' => 'a', // Cyrillic small a
            'А' => 'A', // Cyrillic capital A
            'е' => 'e', // Cyrillic small e
            'Е' => 'E', // Cyrillic capital E
            'о' => 'o', // Cyrillic small o
            'О' => 'O', // Cyrillic capital O
            'р' => 'p', // Cyrillic small p
            'Р' => 'P', // Cyrillic capital P
            'с' => 's', // Cyrillic small s
            'С' => 'S', // Cyrillic capital S
            'у' => 'y', // Cyrillic small u
            'У' => 'Y', // Cyrillic capital Y
            'х' => 'x', // Cyrillic small x
            'Х' => 'X', // Cyrillic capital X
        ];

        $email = strtr($email, $lookalikes);

        // 3. Remove invisible unicode characters (zero-width)
        $email = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}]/u', '', $email);

        // Trim spaces
        return trim($email);
    }
}

if (!function_exists('sendApiError')) {
    /**
     * Send a standardized API error response.
     */
    function sendApiError(
        mixed $data = [],
        ?string $message = null,
        int|string|null $code = null
    ): \Illuminate\Http\JsonResponse {
        $customCode = null;

        if (is_null($code)) {
            $code = Response::HTTP_BAD_REQUEST;
        }

        if (!array_key_exists($code, Response::$statusTexts)) {
            $customCode = $code;
        }

        return response()->json([
            'code' => !is_null($customCode) ? $customCode : $code,
            'message' => $message,
            'details' => $data,
        ], !is_null($customCode) ? \Symfony\Component\HttpFoundation\Response::HTTP_BAD_REQUEST : $code);
    }
}
