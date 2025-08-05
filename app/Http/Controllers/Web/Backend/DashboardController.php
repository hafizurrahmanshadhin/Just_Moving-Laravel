<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller {
    /**
     * Display the dashboard page.
     *
     * @return View
     */
    public function index() {
        $totalAgency   = User::where('role', 'agency')->where('status', 'active')->whereNull('deleted_at')->count();
        $totalAgent    = User::where('role', 'agent')->where('status', 'active')->whereNull('deleted_at')->count();
        $totalUsers    = User::where('role', 'user')->where('status', 'active')->whereNull('deleted_at')->count();
        $totalProperty = Property::where('status', 'active')->whereNull('deleted_at')->count();

        return view('backend.layouts.dashboard.index', compact('totalAgency', 'totalAgent', 'totalUsers', 'totalProperty'));
    }
}
