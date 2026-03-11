<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    /**
     * Display user dashboard.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Redirect admin to admin dashboard
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        
        // Get recent orders
        $recentOrders = $user->orders()
            ->latest()
            ->with('orderItems.menu')
            ->take(5)
            ->get();
        
        // Get recent transactions
        $recentTransactions = $user->transactions()
            ->latest()
            ->take(5)
            ->get();
        
        return view('dashboard', compact('user', 'recentOrders', 'recentTransactions'));
    }
}
