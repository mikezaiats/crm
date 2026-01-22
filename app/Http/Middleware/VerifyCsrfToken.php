<?php

namespace App\Http\Middleware;

use Illuminate\Contracts\Encryption\Encrypter;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class VerifyCsrfToken extends Middleware
{
    /**
     * Indicates whether the XSRF-TOKEN cookie should be set on the response.
     *
     * @var bool
     */
    protected $addHttpCookie = true;

    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array
     */
    protected $except = [

    ];

    public function __construct(Application $app, Encrypter $encrypter)
    {
        $this->except[] = LaravelLocalization::setLocale().'/portal/deposit-fund/callback/zotapay';
        $this->except[] = LaravelLocalization::setLocale().'/portal/deposit-fund/callback/bttpay';
        $this->except[] = LaravelLocalization::setLocale().'/portal/deposit-fund/canceled/*';
        $this->except[] = LaravelLocalization::setLocale().'/portal/deposit-fund/completed/*';
        $this->except[] = '/webhooks/*';
        $this->except[] = '/confirmation/*';

        if (config('telescope.enabled')) {
            $telescopePath = config('telescope.path');
            $this->except[] = "/$telescopePath/*";
        }

        parent::__construct($app, $encrypter);
    }
}
