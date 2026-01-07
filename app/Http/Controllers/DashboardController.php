<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Dashboard Controller
 * Handles authenticated user dashboard
 */
class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        // Require authentication and verification
        $this->middleware(['auth', 'verified.otp']);
    }

    /**
     * Show the application dashboard.
     *
     * @return View
     */
    public function index(): View
    {
        $user = auth()->user();
        
        return view('dashboard', compact('user'));
    }
}
