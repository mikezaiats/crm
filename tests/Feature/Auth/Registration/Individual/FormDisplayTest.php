<?php

declare(strict_types=1);

use App\Http\Components\AuthRegisterIndividual;
use App\Models\AffiliateWebsite;
use Livewire\Livewire;

uses()->group('auth', 'registration', 'individual', 'rendering');

describe('Individual Registration Form', function () {
    // Form Rendering
    test('renders registration form with all required fields', function (AffiliateWebsite $affiliate) {
        $citizenshipLabel = $affiliate->iso === 'cyprus' ? 'Nationality' : 'Citizenship';

        Livewire::test(AuthRegisterIndividual::class)
            ->assertStatus(200)
            ->assertSee('First Name')
            ->assertSee('Last Name')
            ->assertSee('Email')
            ->assertSee('Country of Residence')
            ->assertSee($citizenshipLabel)
            ->assertSee('Country code')
            ->assertSee('Phone')
            ->assertSee('Password');
    });

    // Mount Behavior
    test('countries property is initialized on mount', function () {
        expect(Livewire::test(AuthRegisterIndividual::class)->get('countries'))
            ->toBeArray();
    });

    test('citizenships property is initialized on mount', function () {
        expect(Livewire::test(AuthRegisterIndividual::class)->get('citizenships'))
            ->toBeArray();
    });

    test('sets app_type to individual', function () {
        expect(Livewire::test(AuthRegisterIndividual::class)->get('app_type'))
            ->toBe('individual');
    });

    test('showPassword defaults to true', function () {
        expect(Livewire::test(AuthRegisterIndividual::class)->get('showPassword'))
            ->toBeTrue();
    });

    test('hasOtp is false when otp disabled in config', function () {
        expect(Livewire::test(AuthRegisterIndividual::class)->get('hasOtp'))
            ->toBeFalse();
    });

    test('is_africa_entity matches affiliate iso', function (AffiliateWebsite $affiliate) {
        expect(Livewire::test(AuthRegisterIndividual::class)->get('is_africa_entity'))
            ->toBe($affiliate->iso === 'africa');
    });

    test('buttonLabel defaults to register', function () {
        expect(Livewire::test(AuthRegisterIndividual::class)->get('buttonLabel'))
            ->toBe('register');
    });
})->with('affiliates');
