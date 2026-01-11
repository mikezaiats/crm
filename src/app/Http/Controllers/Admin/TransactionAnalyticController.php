<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class TransactionAnalyticController extends Controller
{
    public function index()
    {
        return view('templates.crm.admin.chart_analytic.transaction_analytics');
    }
}
