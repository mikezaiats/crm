<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ApplicationAnalyticController extends Controller
{
    public function index()
    {
        return view('templates.crm.admin.chart_analytic.applications');
    }
}
