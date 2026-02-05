<?php

use Laravel\Dusk\Browser;

describe('Individual Registration Form Display E2E', function () {

    it('renders all form fields, dropdowns, and register button', function () {
        $this->browse(function (Browser $browser) {
            $browser->visit('/en/register')
                ->waitFor('#registration')
                ->assertPresent('#registration')
                // Labels
                ->assertSee('First Name')
                ->assertSee('Last Name')
                ->assertSee('Email')
                ->assertSee('Country of Residence')
                ->assertSee('Citizenship')
                ->assertSee('Country code')
                ->assertSee('Phone')
                ->assertSee('Password')
                // Input fields
                ->assertVisible('input[wire\:model\.blur="first_name"]')
                ->assertVisible('input[wire\:model\.blur="last_name"]')
                ->assertVisible('input[wire\:model\.blur="email"]')
                ->assertVisible('select[wire\:model\.blur="country"]')
                ->assertVisible('select[wire\:model\.blur="citizenship"]')
                ->assertVisible('input[wire\:model\.blur="post_code"]')
                ->assertVisible('input[wire\:model\.blur="phone"]')
                ->assertVisible('input[wire\:model\.blur="password"]')
                // Dropdowns populated
                ->assertPresent('select[wire\:model\.blur="country"] option')
                ->assertPresent('select[wire\:model\.blur="citizenship"] option')
                // Submit button
                ->assertVisible('#registration button[type="submit"]')
                ->screenshot('form-display-all-fields');
        });
    });

});
