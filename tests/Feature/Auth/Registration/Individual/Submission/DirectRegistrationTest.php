<?php

declare(strict_types=1);

use App\Http\Components\AuthRegisterIndividual;
use App\Models\AffiliateWebsite;
use App\Models\Application;
use App\Models\Country;
use App\Models\User;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

uses()->group('auth', 'registration', 'individual', 'submission', 'direct');

/*
|--------------------------------------------------------------------------
| Helper to get valid registration data
|--------------------------------------------------------------------------
*/
function validRegistrationData(): array
{
    $country = Country::query()->first();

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
| Helper to submit registration form
|--------------------------------------------------------------------------
*/
function submitRegistration(array $data): Testable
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

    if ($component->get('is_africa_entity')) {
        $component->set('unclaimed_assets_policy', true);
    }

    return $component->call('submit');
}

describe('Direct Registration Flow', function () {
    // Successful Registration
    test('creates user in database with correct attributes', function () {
        $data = validRegistrationData();

        submitRegistration($data)->assertHasNoErrors();

        $user = User::whereEmail($data['email'])->first();

        expect($user)->not->toBeNull()
            ->and($user->first_name)->toBe($data['first_name'])
            ->and($user->last_name)->toBe($data['last_name'])
            ->and($user->country_id)->toBe($data['country'])
            ->and($user->citizenship_id)->toBe($data['citizenship']);
    });

    test('creates application linked to affiliate website', function (AffiliateWebsite $affiliate) {
        $data = validRegistrationData();

        submitRegistration($data)->assertHasNoErrors();

        $user = User::whereEmail($data['email'])->first();
        $application = Application::find($user->application_id);

        expect($user)->not->toBeNull()
            ->and($user->application_id)->not->toBeNull()
            ->and($application)->not->toBeNull()
            ->and($application->affiliate_website_id)->toBe($affiliate->id);
    });

    test('sets correct app_type_id for individual', function () {
        $data = validRegistrationData();

        submitRegistration($data)->assertHasNoErrors();

        $user = User::whereEmail($data['email'])->first();
        $application = Application::find($user->application_id);

        expect($application->appType->name)->toBe('individual');
    });

    test('logs in user after registration', function () {
        $data = validRegistrationData();

        submitRegistration($data)->assertHasNoErrors();

        expect(auth()->check())->toBeTrue()
            ->and(auth()->user()->email)->toBe($data['email']);
    });

    test('redirects to dashboard after registration', function () {
        $data = validRegistrationData();

        submitRegistration($data)
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard', ['type' => 'individual']));
    });

    test('stores phone in E.164 format with country code', function () {
        $data = validRegistrationData();

        submitRegistration($data)->assertHasNoErrors();

        $user = User::whereEmail($data['email'])->first();

        expect($user->phone)
            ->toStartWith('+')
            ->toContain('-');
    });

    test('hashes password before storing', function () {
        $data = validRegistrationData();

        submitRegistration($data)->assertHasNoErrors();

        $user = User::whereEmail($data['email'])->first();

        expect($user->password)->not->toBe($data['password'])
            ->and(password_verify($data['password'], $user->password))->toBeTrue();
    });

    // Optional Fields
    test('accepts registration with receive_email_and_sms enabled', function () {
        $data = validRegistrationData();

        $component = Livewire::test(AuthRegisterIndividual::class)
            ->set('first_name', $data['first_name'])
            ->set('last_name', $data['last_name'])
            ->set('email', $data['email'])
            ->set('country', $data['country'])
            ->set('citizenship', $data['citizenship'])
            ->set('post_code', $data['post_code'])
            ->set('phone', $data['phone'])
            ->set('password', $data['password'])
            ->set('receive_email_and_sms', true);

        if ($component->get('is_africa_entity')) {
            $component->set('unclaimed_assets_policy', true);
        }

        $component->call('submit')->assertHasNoErrors();

        expect(User::whereEmail($data['email'])->exists())->toBeTrue();
    });

    test('accepts registration without receive_email_and_sms', function () {
        $data = validRegistrationData();

        $component = Livewire::test(AuthRegisterIndividual::class)
            ->set('first_name', $data['first_name'])
            ->set('last_name', $data['last_name'])
            ->set('email', $data['email'])
            ->set('country', $data['country'])
            ->set('citizenship', $data['citizenship'])
            ->set('post_code', $data['post_code'])
            ->set('phone', $data['phone'])
            ->set('password', $data['password'])
            ->set('receive_email_and_sms', false);

        if ($component->get('is_africa_entity')) {
            $component->set('unclaimed_assets_policy', true);
        }

        $component->call('submit')->assertHasNoErrors();

        expect(User::whereEmail($data['email'])->exists())->toBeTrue();
    });

    // Session Behavior
    test('sets skip_change_password session after successful registration', function () {
        $data = validRegistrationData();

        submitRegistration($data)->assertHasNoErrors();

        expect(session('skip_change_password'))->toBeTrue();
    });

    // Password Validation Flow
    test('password is required when showPassword is true (default)', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->assertSet('showPassword', true)
            ->set('password', '')
            ->call('submit')
            ->assertHasErrors(['password' => 'required']);
    });

    // User Role Assignment
    test('assigns client role to registered user', function () {
        $data = validRegistrationData();

        submitRegistration($data)->assertHasNoErrors();

        $user = User::whereEmail($data['email'])->first();

        expect($user->role->name)->toBe('client');
    });

    // Password History
    test('saves password to password history on registration', function () {
        $data = validRegistrationData();

        submitRegistration($data)->assertHasNoErrors();

        $user = User::whereEmail($data['email'])->first();

        expect($user->passwords()->count())->toBe(1);
    });
})->with('affiliates');
