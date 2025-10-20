<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;

class DashboardKPIController extends Controller
{
    public function index()
    {
        return view('templates.site.dashboard-kpi');
    }
}
