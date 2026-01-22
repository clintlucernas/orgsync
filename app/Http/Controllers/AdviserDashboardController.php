<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdviserDashboardController extends Controller
{
    public function approvals()
    {
        $documents = []; // Replace with actual logic
        return view('adviser.approvals', compact('documents'));
    }

    public function events()
    {
        return view('adviser.events');
    }

    public function organizationDetails()
    {
        return view('adviser.organization-details');
    }

    public function organizations()
    {
        return view('adviser.organizations');
    }
}
