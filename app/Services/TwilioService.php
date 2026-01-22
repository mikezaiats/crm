<?php

namespace App\Services;

use App\Models\User;
use Twilio\Rest\Client;
use Twilio\Http\CurlClient;
use Illuminate\Support\Facades\Http;
use Twilio\Exceptions\TwilioException;
use Twilio\Exceptions\ConfigurationException;
use hisorange\BrowserDetect\Exceptions\Exception;
use Throwable;

class TwilioService
{
    /** Twilio Http Client .
     *
     * @var Client
     */
    protected Client $twilioClient;

    /**
     * Twilio service keys .
     *
     * @var array
     */
    protected array $serviceKeys;

    /**
     * Default channel .
     *
     * @var string
     */
    protected string $defaultChannel = 'sms';

    protected string $verifyTesting = '071978';

    public static $supported_locale = [
        'af', 'ar', 'ca', 'zh',
        'hr', 'cs', 'da', 'nl',
        'en', 'et', 'fi', 'fr',
        'de', 'el', 'he', 'hi',
        'hu', 'id', 'it', 'ja',
        'kn', 'ko', 'lt', 'ms',
        'mr', 'nb', 'pl', 'pt',
        'ro', 'ru', 'sk', 'es',
        'sv', 'tl', 'te', 'th',
        'tr', 'uk', 'vi',
    ];

    /**
     * @throws ConfigurationException
     */
    public function __construct()
    {
        $this->serviceKeys = config('twilio');

        $this->twilioClient = new Client(
            username: $this->serviceKeys['account_sid'],
            password: $this->serviceKeys['auth_token'],
            httpClient: new CurlClient([
                CURLOPT_SSL_VERIFYPEER => !is_local_env(),
            ])
        );
    }

    /**
     * Send verification (OTP) code to the given phone number .
     *
     * @param string $to
     * @param string|null $message
     * @param string|null $channel
     *
     */
    public function sendVerificationCode(string $to, int $digits = 6, $channel = null)
    {
        if (is_null($channel)) {
            $channel = $this->defaultChannel;
        }

        if (!in_array($channel, $this->serviceKeys['available_channels'])) {
            throw new Exception(
                message: __(
                    'response-messages.the_channel_is_not_supported',
                    ['channel' => $channel]
                )
            );
        }

        try {
            $to = convert_to_e164($to);

            $locale = in_array(locale(), self::$supported_locale) ? locale() : 'en';

            $response = $this->twilioClient->verify->v2->services($this->serviceKeys['service_sid'])
                ->verifications
                ->create($to, $channel, [
                    'locale' => $locale,
                    'sendDigits' => $digits,
                ]);

            return [
                'status' => $response->status == 'pending',
                'data' => [],
            ];
        } catch (TwilioException $e) {
            $status_code = $e->getCode();

            report_error([
                'request' => [
                    'to' => $to,
                    'locale' => locale(),
                    'channel' => $channel,
                    'request' => request()->request->all() ?? [],
                ],
                'table_name' => 'TwilioService > sendVerificationCode',
                'error' => $e->getMessage(),
                'application_id' => auth()?->user()?->application_id ?? null,
                'user_id' => auth()?->id() ?? null,
                'ip_address' => ip_address(),
                'debug' => $e,
                'url' => request()->referrer ?? null,
            ]);

            return [
                'status' => false,
                'code' => $status_code,
                'data' => $this->getMessageCode($status_code),
            ];
        } catch (Throwable $e) {
            report_error([
                'request' => [
                    'to' => $to,
                    'locale' => locale(),
                    'channel' => $channel,
                    'request' => request()->request->all() ?? [],
                ],
                'table_name' => 'TwilioService > sendVerificationCode',
                'error' => $e->getMessage(),
                'application_id' => auth()?->user()?->application_id ?? null,
                'user_id' => auth()?->id() ?? null,
                'ip_address' => ip_address(),
                'debug' => $e,
                'url' => request()->referrer ?? null,
            ]);

            return [
                'status' => false,
                'code' => 0,
                'data' => [
                    'key' => 'service_error',
                    'message' => 'SMS service unavailable',
                ],
            ];
        }
    }

    /**
     * Verify if the given code have been sent to the given phone number .
     *
     * @param string $code
     * @param string $to
     * @return bool
     */
    public function verifyVerificationCode(string $code, string $to): bool
    {
        try {
            if (session()->has('user_register_step')) {
                $sessionData = collect(session('user_register_step'));

                $user = new User([
                    'first_name' => $sessionData->get('first_name'),
                    'last_name' => $sessionData->get('last_name'),
                    'email' => $sessionData->get('email'),
                ]);

                if ($user->isTest() && $code === $this->verifyTesting) {
                    return true;
                }
            }

            $to = convert_to_e164($to);

            return $this->twilioClient->verify->v2->services($this->serviceKeys['service_sid'])
                ->verificationChecks
                ->create([
                    'code' => $code,
                    'to' => $to,
                ])->valid;
        } catch (TwilioException $e) {
            report_error([
                'request' => [
                    'to' => $to,
                    'code' => $code,
                    'locale' => locale(),
                    'request' => request()->request->all() ?? [],
                ],
                'table_name' => 'TwilioService > verifyVerificationCode',
                'error' => $e->getMessage(),
                'application_id' => auth()?->user()?->application_id ?? null,
                'user_id' => auth()?->id() ?? null,
                'ip_address' => ip_address(),
                'debug' => $e,
                'url' => request()->referrer ?? null,
            ]);

            return false;
        }
    }

    private function getMessageCode($code)
    {
        return match ($code) {
            60200 => [
                'key' => 'invalid_phone_number',
                'message' => 'Invalid phone number',
            ],
            default => [
                'key' => 'unknown_error',
                'message' => 'Unknown error',
            ],
        };
    }
}
