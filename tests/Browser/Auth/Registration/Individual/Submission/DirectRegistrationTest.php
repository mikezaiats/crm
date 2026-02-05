<?php

use App\Models\Application;
use App\Models\Country;
use App\Models\User;
use Laravel\Dusk\Browser;

/*
|--------------------------------------------------------------------------
| Helper to fill registration form in browser
|--------------------------------------------------------------------------
*/
function fillRegistrationForm(Browser $browser, array $testData, Country $country): Browser
{
    return $browser->visit('/en/register')
        ->waitFor('#registration')
        ->waitFor('input[wire\:model\.blur="first_name"]')
        // First name
        ->click('input[wire\:model\.blur="first_name"]')
        ->typeSlowly('input[wire\:model\.blur="first_name"]', $testData['first_name'], 50)
        ->click('input[wire\:model\.blur="last_name"]')
        ->pause(300)
        // Last name
        ->typeSlowly('input[wire\:model\.blur="last_name"]', $testData['last_name'], 50)
        ->click('input[wire\:model\.blur="email"]')
        ->pause(300)
        // Email
        ->typeSlowly('input[wire\:model\.blur="email"]', $testData['email'], 50)
        ->pause(300)
        // Country & Citizenship
        ->select('select[wire\:model\.blur="country"]', $country->id)
        ->pause(400)
        ->select('select[wire\:model\.blur="citizenship"]', $country->id)
        ->pause(300)
        // Post code
        ->click('input[wire\:model\.blur="post_code"]')
        ->keys('input[wire\:model\.blur="post_code"]', ['{control}', 'a'], '{backspace}')
        ->typeSlowly('input[wire\:model\.blur="post_code"]', $country->phone_code, 50)
        ->click('input[wire\:model\.blur="phone"]')
        ->pause(300)
        // Phone
        ->typeSlowly('input[wire\:model\.blur="phone"]', $testData['phone'], 50)
        ->click('input[wire\:model\.blur="password"]')
        ->pause(300)
        // Password
        ->typeSlowly('input[wire\:model\.blur="password"]', $testData['password'], 50)
        ->pause(300);
}

describe('Individual Direct Registration E2E', function () {

    beforeEach(function () {
        $this->country = Country::query()->first();
        $this->testData = [
            'first_name' => fake()->regexify('[A-Z][a-z]{4,8}'),
            'last_name' => fake()->regexify('[A-Z][a-z]{4,8}'),
            'email' => fake()->unique()->userName() . '@gmail.com',
            'phone' => fake()->numerify('#########'),
            'password' => 'Abcdef1!',
        ];
    });

    /*
    |--------------------------------------------------------------------------
    | Successful Registration
    |--------------------------------------------------------------------------
    */

    it('redirects to dashboard and authenticates user after registration', function () {
        $this->browse(function (Browser $browser) {
            fillRegistrationForm($browser, $this->testData, $this->country)
                ->press('Register')
                ->waitUntilMissing('#registration', 15)
                ->assertPathContains('dashboard')
                ->assertAuthenticated()
                ->screenshot('direct-registration-redirect-auth');
        });
    });

    it('creates user with correct attributes, hashed password, and E.164 phone', function () {
        $this->browse(function (Browser $browser) {
            fillRegistrationForm($browser, $this->testData, $this->country)
                ->press('Register')
                ->waitUntilMissing('#registration', 15)
                ->screenshot('direct-registration-user-data');
        });

        $user = User::whereEmail($this->testData['email'])->first();

        expect($user)->not->toBeNull()
            ->and($user->first_name)->toBe($this->testData['first_name'])
            ->and($user->last_name)->toBe($this->testData['last_name'])
            ->and($user->country_id)->toBe($this->country->id)
            ->and($user->citizenship_id)->toBe($this->country->id)
            ->and($user->phone)->toStartWith('+')->toContain('-')
            ->and($user->password)->not->toBe($this->testData['password'])
            ->and(password_verify($this->testData['password'], $user->password))->toBeTrue();
    });

    it('assigns client role and creates individual application', function () {
        $this->browse(function (Browser $browser) {
            fillRegistrationForm($browser, $this->testData, $this->country)
                ->press('Register')
                ->waitUntilMissing('#registration', 15)
                ->screenshot('direct-registration-role-app');
        });

        $user = User::whereEmail($this->testData['email'])->first();
        $application = Application::find($user->application_id);

        expect($user->role->name)->toBe('client')
            ->and($user->application_id)->not->toBeNull()
            ->and($application)->not->toBeNull()
            ->and($application->appType->name)->toBe('individual');
    });

    /*
    |--------------------------------------------------------------------------
    | Optional Fields
    |--------------------------------------------------------------------------
    */

    it('accepts registration with receive_email_and_sms checkbox', function () {
        $this->browse(function (Browser $browser) {
            fillRegistrationForm($browser, $this->testData, $this->country)
                ->check('#receive_email_and_sms')
                ->press('Register')
                ->waitUntilMissing('#registration', 15)
                ->screenshot('direct-registration-with-sms-opt-in');
        });

        expect(User::whereEmail($this->testData['email'])->exists())->toBeTrue();
    });

    it('accepts registration without receive_email_and_sms checkbox', function () {
        $this->browse(function (Browser $browser) {
            fillRegistrationForm($browser, $this->testData, $this->country)
                ->press('Register')
                ->waitUntilMissing('#registration', 15)
                ->screenshot('direct-registration-without-sms-opt-in');
        });

        expect(User::whereEmail($this->testData['email'])->exists())->toBeTrue();
    });

});
