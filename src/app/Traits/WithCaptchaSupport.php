<?php

namespace App\Traits;

use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;
use Mews\Captcha\Captcha;

trait WithCaptchaSupport
{
    public $captcha;

    public $captchaData;

    public $captchaConfig;

    public function mountWithCaptchaSupport(): void
    {
        if (site_config('captcha_enabled') == 'numeric') {
            $this->captchaConfig = 'flat';
            $this->captchaData = resolve(Captcha::class)->create($this->captchaConfig, true);
        }
    }

    public function captchaRules(): array
    {
        $captchaKey = $this->captchaData['key'] ?? null;

        $this->refreshCaptcha();

        return [
            Rule::requiredIf(fn () => in_array(site_config('captcha_enabled'), ['numeric', 'cloudflare'], true)),
            Rule::when(site_config('captcha_enabled') === 'numeric', [
                "captcha_api:$captchaKey,{$this->captchaConfig}",
                'numeric',
                'max_digits:6',
            ]),
            function ($attribute, $value, $fail) {
                if (site_config('captcha_enabled') !== 'cloudflare') {
                    return;
                }

                if (blank($value)) {
                    $fail(__('validation.invalid_captcha'));

                    return;
                }

                $response = Http::retry(3, 100)
                    ->asForm()
                    ->acceptJson()
                    ->post(config('cloudflare.challenges_url'), [
                        'secret' => config('cloudflare.secret_key'),
                        'response' => $value,
                        'remoteip' => ip_address(),
                    ]);

                if (!$response->ok() || !$response->json('success')) {
                    $fail(__('validation.invalid_captcha'));
                }
            },
        ];
    }

    public function refreshCaptcha(): void
    {
        if (site_config('captcha_enabled') == 'cloudflare') {
            $this->dispatchBrowserEvent('reset-captcha');
        } elseif (site_config('captcha_enabled') == 'numeric') {
            $this->captchaData = resolve(Captcha::class)->create($this->captchaConfig, true);
        }
    }

    public function updatedCaptchaData(): void
    {
        $this->captcha = null;
    }
}
