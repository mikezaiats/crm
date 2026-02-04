<?php

declare(strict_types=1);

use App\Http\Components\AuthRegisterIndividual;
use App\Models\AffiliateWebsite;
use App\Models\Country;
use App\Models\User;
use Livewire\Livewire;

uses()->group('auth', 'registration', 'individual', 'submission', 'otp');

/*
|--------------------------------------------------------------------------
| OTP Flow Tests
|
| OTP behavior depends on two conditions:
| 1. Config: entity_config.has_onboarding_otp = 'true'
| 2. Country: otp_verification_channels is set (array of channels)
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Helper to get valid registration data
|--------------------------------------------------------------------------
*/
function otpRegistrationData(Country $country): array
{
    return [
        'first_name' => fake()->regexify('[A-Z][a-z]{4,8}'),
        'last_name' => fake()->regexify('[A-Z][a-z]{4,8}'),
        'email' => fake()->unique()->userName() . '@gmail.com',
        'country' => $country->id,
        'citizenship' => $country->id,
        'post_code' => $country->phone_code,
        'phone' => fake()->numerify('#########'),
        'password' => 'Abcdef1!',
    ];
}

/*
|--------------------------------------------------------------------------
| Helper to submit OTP registration form
|--------------------------------------------------------------------------
*/
function submitOtpRegistration(array $data, AffiliateWebsite $affiliate): \Livewire\Features\SupportTesting\Testable
{
    $component = Livewire::test(AuthRegisterIndividual::class)
        ->set('first_name', $data['first_name'])
        ->set('last_name', $data['last_name'])
        ->set('email', $data['email'])
        ->set('country', $data['country'])
        ->set('citizenship', $data['citizenship'])
        ->set('post_code', $data['post_code'])
        ->set('phone', $data['phone'])
        ->set('password', $data['password']);

    if ($affiliate->iso === 'africa') {
        $component->set('unclaimed_assets_policy', true);
    }

    return $component->call('submit');
}

/*
|--------------------------------------------------------------------------
| Helper to setup OTP with channels
|--------------------------------------------------------------------------
*/
function setupOtpWithChannels(Country $country): void
{
    config(['entity_config.has_onboarding_otp' => 'true']);
    $country->update(['otp_verification_channels' => ['sms', 'email']]);
}

/*
|--------------------------------------------------------------------------
| Helper to setup OTP without channels
|--------------------------------------------------------------------------
*/
function setupOtpWithoutChannels(Country $country): void
{
    config(['entity_config.has_onboarding_otp' => 'true']);
    $country->update(['otp_verification_channels' => null]);
}

/*
|--------------------------------------------------------------------------
| Helper to setup OTP disabled
|--------------------------------------------------------------------------
*/
function setupOtpDisabled(Country $country): void
{
    config(['entity_config.has_onboarding_otp' => 'false']);
    $country->update(['otp_verification_channels' => ['sms', 'email']]);
}

describe('OTP Flow', function () {

    beforeEach(function () {
        $this->country = Country::query()->first();
    });

    // OTP Enabled with Channels Configured
    test('hasOtp is true when OTP is enabled in config', function (AffiliateWebsite $affiliate) {
        setupOtpWithChannels($this->country);

        expect(Livewire::test(AuthRegisterIndividual::class)->get('hasOtp'))->toBeTrue();
    });

    test('button label is send_otp when OTP enabled and channels configured', function (AffiliateWebsite $affiliate) {
        setupOtpWithChannels($this->country);

        $component = Livewire::test(AuthRegisterIndividual::class)
            ->set('country', $this->country->id);

        expect($component->get('hasOtp'))->toBeTrue()
            ->and($component->get('otpChannels'))->toBe(['sms', 'email'])
            ->and($component->get('buttonLabel'))->toBe('send_otp');
    });

    test('redirects to otp-verify-register on submit', function (AffiliateWebsite $affiliate) {
        setupOtpWithChannels($this->country);

        $data = otpRegistrationData($this->country);

        submitOtpRegistration($data, $affiliate)
            ->assertHasNoErrors()
            ->assertRedirect(route('otp-verify-register'));
    });

    test('stores user data in session for OTP verification', function (AffiliateWebsite $affiliate) {
        setupOtpWithChannels($this->country);

        $data = otpRegistrationData($this->country);

        submitOtpRegistration($data, $affiliate)->assertHasNoErrors();

        $sessionData = session('user_register_step');

        expect($sessionData)->not->toBeNull()
            ->and($sessionData['email'])->toBe($data['email'])
            ->and($sessionData['first_name'])->toBe($data['first_name']);
    });

    test('does not create user before OTP verification', function (AffiliateWebsite $affiliate) {
        setupOtpWithChannels($this->country);

        $data = otpRegistrationData($this->country);

        submitOtpRegistration($data, $affiliate)->assertHasNoErrors();

        expect(User::whereEmail($data['email'])->exists())->toBeFalse();
    });

    test('does not log in user before OTP verification', function (AffiliateWebsite $affiliate) {
        setupOtpWithChannels($this->country);

        $data = otpRegistrationData($this->country);

        submitOtpRegistration($data, $affiliate)->assertHasNoErrors();

        expect(auth()->check())->toBeFalse();
    });

    // OTP Enabled without Channels Configured
    test('hasOtp is true but otpChannels is empty when no channels configured', function (AffiliateWebsite $affiliate) {
        setupOtpWithoutChannels($this->country);

        $component = Livewire::test(AuthRegisterIndividual::class)
            ->set('country', $this->country->id);

        expect($component->get('hasOtp'))->toBeTrue()
            ->and($component->get('otpChannels'))->toBeNull();
    });

    test('button label falls back to register when no channels configured', function (AffiliateWebsite $affiliate) {
        setupOtpWithoutChannels($this->country);

        $component = Livewire::test(AuthRegisterIndividual::class)
            ->set('country', $this->country->id);

        expect($component->get('buttonLabel'))->toBe('register');
    });

    /**
     * @note Known issue: When OTP is enabled but country has no channels,
     * the submit() method still enters OTP flow and crashes because
     * initializeOtpFlow() expects an array but receives null.
     */
    test('submit throws TypeError when OTP enabled but no channels configured', function (AffiliateWebsite $affiliate) {
        setupOtpWithoutChannels($this->country);

        $data = otpRegistrationData($this->country);

        expect(fn () => submitOtpRegistration($data, $affiliate))->toThrow(TypeError::class);
    });

    // OTP Disabled
    test('hasOtp is false when OTP is disabled in config', function (AffiliateWebsite $affiliate) {
        setupOtpDisabled($this->country);

        expect(Livewire::test(AuthRegisterIndividual::class)->get('hasOtp'))->toBeFalse();
    });

    test('button label is register when OTP is disabled', function (AffiliateWebsite $affiliate) {
        setupOtpDisabled($this->country);

        $component = Livewire::test(AuthRegisterIndividual::class)
            ->set('country', $this->country->id);

        expect($component->get('buttonLabel'))->toBe('register');
    });

    test('registers directly when OTP is disabled regardless of channels', function (AffiliateWebsite $affiliate) {
        setupOtpDisabled($this->country);

        $data = otpRegistrationData($this->country);

        submitOtpRegistration($data, $affiliate)
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard', ['type' => 'individual']));

        expect(User::whereEmail($data['email'])->exists())->toBeTrue()
            ->and(auth()->check())->toBeTrue();
    });

})->with('affiliates');
