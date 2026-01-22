<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class CopyTradingController extends Controller
{
    private $user;

    public function providers()
    {
        $user = auth()->user();

        $configs = site_config([
            'copy_trading_url',
            'copy_trading_rating',
        ], $user->application->affiliateWebsite->name);

        $hasRealMtAccount = $user->application()->hasReal()->exists();

        $verified = $user->can('auth-open-trading-account');

        return view('templates.crm.members.copy-trading', compact('user', 'configs', 'hasRealMtAccount', 'verified'));
    }
}
