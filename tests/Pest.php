<?php

declare(strict_types=1);

uses(
    Tests\DuskTestCase::class,
    Illuminate\Foundation\Testing\DatabaseTruncation::class,
)->in('Browser');

use App\Models\AffiliateWebsite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;

/*
|--------------------------------------------------------------------------
| Test Case Bindings
|--------------------------------------------------------------------------
*/

uses(Tests\TestCase::class, RefreshDatabase::class)
    ->beforeEach(function () {
        Http::preventStrayRequests();
        Http::fake();
        Mail::fake();
        Notification::fake();
        Queue::fake();
    })
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Helper Functions
|--------------------------------------------------------------------------
*/

function asAffiliate(string $iso): AffiliateWebsite
{
    $affiliate = AffiliateWebsite::whereIso($iso)->firstOrFail();

    // Set host on the existing request instance
    $request = app('request');
    $request->headers->set('HOST', $affiliate->name);
    $request->server->set('HTTP_HOST', $affiliate->name);
    $request->server->set('SERVER_NAME', $affiliate->name);

    config([
        'entity_config.captcha_enabled' => null,
        'entity_config.has_onboarding_otp' => 'false',
    ]);

    return $affiliate;
}
