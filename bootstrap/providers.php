<?php

return [
    /*
     * Application Service Providers...
     */
    App\Providers\AppServiceProvider::class,
    App\Providers\AuthServiceProvider::class,
    App\Providers\BroadcastServiceProvider::class,
    App\Providers\EventServiceProvider::class,
    App\Providers\MembersServiceProvider::class,
    App\Providers\CallerServiceProvider::class,

    /*
     * Package Service Providers...
     */
    App\Providers\RepositoryServiceProvider::class,

    /*
     * Package Service Providers...
     */
    Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider::class,
    Laravel\Socialite\SocialiteServiceProvider::class,
    SocialiteProviders\Manager\ServiceProvider::class,
    Barryvdh\DomPDF\ServiceProvider::class,
    Intervention\Image\Laravel\ServiceProvider::class,
    Mews\Captcha\CaptchaServiceProvider::class,
];
