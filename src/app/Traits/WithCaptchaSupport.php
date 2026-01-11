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
            'nullable',
            Rule::requiredIf(function () {
                return in_array(site_config('captcha_enabled'), ['numeric', 'cloudflare']);
            }),
            Rule::when(site_config('captcha_enabled') == 'numeric', [
                "captcha_api:$captchaKey,{$this->captchaConfig}",
                'numeric',
                'max_digits:6',
            ]),
            function ($attribute, $value, $fail) {
                if (site_config('captcha_enabled') != 'cloudflare') {
                    return;
                }

                $response = Http::retry(3, 100)
                    ->asForm()
                    ->acceptJson()
                    ->post(config('cloudflare.challenges_url'), [
                        'secret' => config('cloudflare.secret_key'),
                        'response' => $this->captcha,
                    ]);

                if (!$response->json('success', false)) {
                    $fail(__('validation.invalid_captcha'))->translate();

                    return;
                }
            }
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
