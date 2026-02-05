<?php

use App\Models\User;
use Laravel\Dusk\Browser;

describe('Individual Registration Validation E2E', function () {

    /*
    |--------------------------------------------------------------------------
    | Required Fields
    |--------------------------------------------------------------------------
    */

    it('shows errors for all required fields when submitting empty form', function () {
        $this->browse(function (Browser $browser) {
            $browser->visit('/en/register')
                ->waitFor('#registration')
                ->press('Register')
                ->waitFor('.has-error')
                ->assertPresent('input[wire\:model\.blur="first_name"] ~ .has-error, input[wire\:model\.blur="first_name"].is-invalid')
                ->assertSee('First Name')
                ->assertSee('Last Name')
                ->assertSee('Email')
                ->assertSee('Phone')
                ->assertSee('Password')
                ->screenshot('validation-required-fields');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Name Format
    |--------------------------------------------------------------------------
    */

    it('shows errors for invalid name formats', function () {
        $this->browse(function (Browser $browser) {
            $browser->visit('/en/register')
                ->waitFor('#registration')
                // First name with numbers
                ->type('input[wire\:model\.blur="first_name"]', 'John123')
                ->click('input[wire\:model\.blur="last_name"]')
                ->pause(500)
                // Last name with special characters
                ->type('input[wire\:model\.blur="last_name"]', 'Doe@123')
                ->click('input[wire\:model\.blur="email"]')
                ->pause(500)
                ->press('Register')
                ->waitFor('.has-error')
                ->screenshot('validation-name-format');
        });
    });

    it('shows error when first name exceeds 50 characters', function () {
        $this->browse(function (Browser $browser) {
            $browser->visit('/en/register')
                ->waitFor('#registration')
                ->type('input[wire\:model\.blur="first_name"]', str_repeat('A', 51))
                ->click('input[wire\:model\.blur="last_name"]')
                ->pause(500)
                ->press('Register')
                ->waitFor('.has-error')
                ->screenshot('validation-name-max-length');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Email Rules
    |--------------------------------------------------------------------------
    */

    it('shows errors for invalid email formats', function () {
        $this->browse(function (Browser $browser) {
            $browser->visit('/en/register')
                ->waitFor('#registration')
                ->type('input[wire\:model\.blur="email"]', 'invalid-email-format')
                ->click('input[wire\:model\.blur="phone"]')
                ->pause(1000)
                ->press('Register')
                ->pause(2000)
                ->assertSee('email')
                ->screenshot('validation-email-format');
        });
    });

    it('shows error when email contains plus character', function () {
        $this->browse(function (Browser $browser) {
            $browser->visit('/en/register')
                ->waitFor('#registration')
                ->type('input[wire\:model\.blur="email"]', 'test+alias@gmail.com')
                ->click('input[wire\:model\.blur="phone"]')
                ->pause(500)
                ->press('Register')
                ->waitFor('.has-error')
                ->screenshot('validation-email-plus-rejected');
        });
    });

    it('shows error when email already exists', function () {
        $existingEmail = 'existing_' . fake()->unique()->userName() . '@gmail.com';
        User::factory()->create(['email' => $existingEmail]);

        $this->browse(function (Browser $browser) use ($existingEmail) {
            $browser->visit('/en/register')
                ->waitFor('#registration')
                ->type('input[wire\:model\.blur="email"]', $existingEmail)
                ->click('input[wire\:model\.blur="phone"]')
                ->pause(500)
                ->press('Register')
                ->waitFor('.has-error')
                ->screenshot('validation-email-unique');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Phone Rules
    |--------------------------------------------------------------------------
    */

    it('shows errors for invalid phone input', function () {
        $this->browse(function (Browser $browser) {
            $browser->visit('/en/register')
                ->waitFor('#registration')
                // Phone with letters
                ->type('input[wire\:model\.blur="phone"]', 'abc12345678')
                ->click('input[wire\:model\.blur="password"]')
                ->pause(500)
                ->press('Register')
                ->waitFor('.has-error')
                ->screenshot('validation-phone-format');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Country Code Rules
    |--------------------------------------------------------------------------
    */

    it('shows error for invalid country code', function () {
        $this->browse(function (Browser $browser) {
            $browser->visit('/en/register')
                ->waitFor('#registration')
                ->type('input[wire\:model\.blur="post_code"]', 'abc')
                ->click('input[wire\:model\.blur="phone"]')
                ->pause(500)
                ->press('Register')
                ->waitFor('.has-error')
                ->screenshot('validation-country-code-format');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Password Rules
    |--------------------------------------------------------------------------
    */

    it('shows errors for invalid passwords', function () {
        $this->browse(function (Browser $browser) {
            $browser->visit('/en/register')
                ->waitFor('#registration')
                // Too short, missing uppercase, digit, special char
                ->type('input[wire\:model\.blur="password"]', 'abc')
                ->click('input[wire\:model\.blur="first_name"]')
                ->pause(500)
                ->press('Register')
                ->waitFor('.has-error')
                ->screenshot('validation-password-rules');
        });
    });

});
