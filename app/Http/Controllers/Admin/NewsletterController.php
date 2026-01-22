<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class NewsletterController extends Controller
{
    public function index()
    {
        return view('templates.crm.members.newsletter');
    }
}
