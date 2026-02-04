<?php

declare(strict_types=1);

use App\Http\Components\AuthRegisterIndividual;
use App\Models\AffiliateWebsite;
use App\Models\AffiliateWebsiteException;
use App\Models\Country;
use Livewire\Livewire;

uses()->group('auth', 'registration', 'individual', 'submission', 'contact-request');

/*
|--------------------------------------------------------------------------
| Contact Request Flow (Waiting List)
|
| When a country has an AffiliateWebsiteException without redirect,
| it triggers the "waiting list" action:
| - showPassword becomes false
| - buttonLabel changes to 'notify_me_once_available'
| - The AcceptedRegulationCountry validation rule rejects the country
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Helper to create waiting list exception for a country
|--------------------------------------------------------------------------
*/
function createWaitingListException(AffiliateWebsite $affiliate, Country $country): void
{
    AffiliateWebsiteException::query()->create([
        'affiliate_website_id' => $affiliate->id,
        'country_ids' => [(string) $country->id],
        'source' => 'all',
        'redirect_affiliate_website_id' => null,
    ]);
}

/*
|--------------------------------------------------------------------------
| Helper to get valid contact request data (no password needed)
|--------------------------------------------------------------------------
*/
function contactRequestData(Country $country): array
{
    return [
        'first_name' => fake()->regexify('[A-Z][a-z]{4,8}'),
        'last_name' => fake()->regexify('[A-Z][a-z]{4,8}'),
        'email' => fake()->unique()->userName() . '@gmail.com',
        'country' => $country->id,
        'citizenship' => $country->id,
        'post_code' => $country->phone_code,
        'phone' => fake()->numerify('#########'),
    ];
}

describe('Contact Request Flow (Waiting List)', function () {
    beforeEach(function () {
        $this->country = Country::query()->first();
    });

    test('showPassword is false when country is on waiting list', function (AffiliateWebsite $affiliate) {
        createWaitingListException($affiliate, $this->country);

        $component = Livewire::test(AuthRegisterIndividual::class)
            ->set('country', $this->country->id);

        expect($component->get('showPassword'))->toBeFalse();
    });

    test('button label changes to notify_me_once_available', function (AffiliateWebsite $affiliate) {
        createWaitingListException($affiliate, $this->country);

        $component = Livewire::test(AuthRegisterIndividual::class)
            ->set('country', $this->country->id);

        expect($component->get('buttonLabel'))->toBe('notify_me_once_available');
    });

    test('validation fails with error for waiting list country', function (AffiliateWebsite $affiliate) {
        createWaitingListException($affiliate, $this->country);

        $data = contactRequestData($this->country);

        Livewire::test(AuthRegisterIndividual::class)
            ->set('first_name', $data['first_name'])
            ->set('last_name', $data['last_name'])
            ->set('email', $data['email'])
            ->set('country', $data['country'])
            ->set('citizenship', $data['citizenship'])
            ->set('post_code', $data['post_code'])
            ->set('phone', $data['phone'])
            ->call('submit')
            ->assertHasErrors(['country']);
    });

    test('password is not required when showPassword is false', function (AffiliateWebsite $affiliate) {
        createWaitingListException($affiliate, $this->country);

        $data = contactRequestData($this->country);

        Livewire::test(AuthRegisterIndividual::class)
            ->set('country', $this->country->id)
            ->set('first_name', $data['first_name'])
            ->set('last_name', $data['last_name'])
            ->set('email', $data['email'])
            ->set('citizenship', $data['citizenship'])
            ->set('post_code', $data['post_code'])
            ->set('phone', $data['phone'])
            ->set('password', '')
            ->call('submit')
            ->assertHasNoErrors(['password'])
            ->assertHasErrors(['country']);
    });
})->with('affiliates');
