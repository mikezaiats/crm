<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardKPIController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index()
    {
        return view('templates.crm.admin.dashboard.dashboard-kpi');
    }
}
