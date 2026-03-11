<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard.
     */
    public function index(): View
    {
        // Statistics
        $totalUsers = User::where('role', 'user')->count();
        $totalMenus = Menu::count();
        $totalCategories = Category::count();
        
        // Orders statistics
        $todayOrders = Order::whereDate('created_at', today())->count();
        $pendingOrders = Order::where('status', Order::STATUS_PENDING)->count();
        $readyOrders = Order::where('status', Order::STATUS_READY)->count();
        $totalRevenue = Order::whereIn('status', [Order::STATUS_PICKED_UP])->sum('total_price');
        $todayRevenue = Order::whereDate('created_at', today())
            ->where('status', Order::STATUS_PICKED_UP)
            ->sum('total_price');
        
        // Today's orders grouped by pickup time
        $break1Orders = Order::whereDate('order_date', today())
            ->where('pickup_time', Order::PICKUP_BREAK_1)
            ->whereIn('status', [Order::STATUS_PENDING, Order::STATUS_CONFIRMED, Order::STATUS_READY, Order::STATUS_LATE])
            ->with('user', 'orderItems.menu')
            ->get();
            
        $break2Orders = Order::whereDate('order_date', today())
            ->where('pickup_time', Order::PICKUP_BREAK_2)
            ->whereIn('status', [Order::STATUS_PENDING, Order::STATUS_CONFIRMED, Order::STATUS_READY, Order::STATUS_LATE, Order::STATUS_RESCHEDULED])
            ->with('user', 'orderItems.menu')
            ->get();
        
        // Recent orders
        $recentOrders = Order::with('user', 'orderItems.menu')
            ->latest()
            ->take(10)
            ->get();
        
        // Low stock items
        $lowStockMenus = Menu::where('stock', '<', 10)
            ->where('is_available', true)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalUsers',
            'totalMenus',
            'totalCategories',
            'todayOrders',
            'pendingOrders',
            'readyOrders',
            'totalRevenue',
            'todayRevenue',
            'break1Orders',
            'break2Orders',
            'recentOrders',
            'lowStockMenus'
        ));
    }
}
