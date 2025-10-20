<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;

class OnlineFormController extends Controller
{
    public function tradingAccount()
    {
        return view('templates.site.create-trading-account');
    }
}
