<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MarketReportAnalyticController extends Controller
{
    public function index(Request $request)
    {
        return view('templates.crm.admin.chart_analytic.market_reports');
    }
}
