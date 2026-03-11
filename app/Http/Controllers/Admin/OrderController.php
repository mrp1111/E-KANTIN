<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display orders list.
     */
    public function index(Request $request): View
    {
        $orders = Order::with('user', 'orderItems.menu')
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->latest()
            ->paginate(20);
        
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Display order detail.
     */
    public function show(Order $order): View
    {
        $order->load('user', 'orderItems.menu');
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,ready,picked_up,late,rescheduled,cancelled,auto_cancelled',
        ]);

        $order->update($validated);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
