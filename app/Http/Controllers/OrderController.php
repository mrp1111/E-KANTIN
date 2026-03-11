<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Menu;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    /**
     * Display user's orders.
     */
    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with('orderItems.menu')
            ->latest()
            ->paginate(10);
        
        return view('orders.index', compact('orders'));
    }

    /**
     * Display order detail.
     */
    public function show(Order $order): View
    {
        // Ensure user can only view their own orders
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('orderItems.menu');
        
        return view('orders.show', compact('order'));
    }

    /**
     * Create new order.
     */
    public function store(Request $request): RedirectResponse
    {
        // Mode dummy: lewati validasi waktu pemesanan jika DUMMY_MODE aktif
        $dummyMode = env('DUMMY_MODE', false);
        $currentHour = now()->hour;
        $currentMinute = now()->minute;
        $currentTime = $currentHour * 60 + $currentMinute; // Convert to minutes
        $orderStartTime = 8 * 60; // 08:00 in minutes
        $orderEndTime = 13 * 60;  // 13:00 in minutes
        if (!$dummyMode) {
            if ($currentTime < $orderStartTime || $currentTime >= $orderEndTime) {
                return back()->with('error', 'Pemesanan hanya dapat dilakukan antara jam 08:00 - 13:00.');
            }
        }

        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
            'pickup_time' => 'required|in:break_1,break_2',
            'notes' => 'nullable|string|max:500',
        ]);

        // Validate pickup time logic
        $pickupTime = $request->pickup_time;
        $break1Deadline = 9 * 60 + 20; // 09:20 in minutes
        if (!$dummyMode) {
            if ($pickupTime === 'break_1' && $currentTime >= $break1Deadline) {
                return back()->with('error', 'Sudah melewati jam istirahat pertama (09:20). Silakan pilih istirahat kedua (12:00).');
            }
        }

        $user = $request->user();

        try {
            DB::beginTransaction();

            $totalPrice = 0;
            $orderItems = [];

            // Validate stock and calculate total
            foreach ($request->items as $item) {
                $menu = Menu::lockForUpdate()->findOrFail($item['menu_id']);

                if (!$menu->is_available) {
                    throw new \Exception("Menu {$menu->name} tidak tersedia.");
                }

                if ($menu->stock < $item['quantity']) {
                    throw new \Exception("Stok tidak cukup untuk {$menu->name}. Tersedia: {$menu->stock}");
                }

                $subtotal = $menu->price * $item['quantity'];
                $totalPrice += $subtotal;

                $orderItems[] = [
                    'menu' => $menu,
                    'quantity' => $item['quantity'],
                    'price' => $menu->price,
                    'subtotal' => $subtotal,
                ];
            }

            // Check user balance
            if ($user->balance < $totalPrice) {
                throw new \Exception('Saldo tidak cukup. Silakan isi ulang saldo Anda.');
            }

            // Calculate pickup datetime and deadline
            $orderDate = now()->toDateString();
            $orderTime = now()->toTimeString();
            $pickupTimeStr = Order::PICKUP_TIMES[$pickupTime];
            $pickupDatetime = \Carbon\Carbon::parse($orderDate . ' ' . $pickupTimeStr);
            $pickupDeadline = $pickupDatetime->copy()->addMinutes(Order::PICKUP_WINDOW_MINUTES);

            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'total_price' => $totalPrice,
                'status' => Order::STATUS_PENDING,
                'notes' => $request->notes,
                'order_date' => $orderDate,
                'order_time' => $orderTime,
                'pickup_time' => $pickupTime,
                'pickup_datetime' => $pickupDatetime,
                'pickup_deadline' => $pickupDeadline,
            ]);

            // Create order items and update stock
            foreach ($orderItems as $item) {
                $order->orderItems()->create([
                    'menu_id' => $item['menu']->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Update stock using Menu model method
                $item['menu']->decreaseStock($item['quantity']);
            }

            // Update user balance
            $balanceBefore = $user->balance;
            $user->decrement('balance', $totalPrice);

            // Create transaction record
            Transaction::create([
                'user_id' => $user->id,
                'type' => 'order',
                'amount' => $totalPrice,
                'description' => "Order #{$order->id}",
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceBefore - $totalPrice,
            ]);

            DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', 'Pesanan berhasil dibuat! Silakan ambil pesanan pada ' . $order->getPickupTimeLabel());

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Cancel order (only pending orders).
     */
    public function destroy(Order $order): RedirectResponse
    {
        // Ensure user can only cancel their own orders
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Only pending orders can be cancelled.');
        }

        try {
            DB::beginTransaction();

            // Restore stock
            foreach ($order->orderItems as $item) {
                $item->menu->increment('stock', $item->quantity);
            }

            // Refund balance
            $user = $order->user;
            $balanceBefore = $user->balance;
            $user->increment('balance', $order->total_price);

            // Create refund transaction
            Transaction::create([
                'user_id' => $user->id,
                'type' => 'refund',
                'amount' => $order->total_price,
                'description' => "Refund for Order #{$order->id}",
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceBefore + $order->total_price,
            ]);

            // Update order status
            $order->update(['status' => 'cancelled']);

            DB::commit();

            return redirect()->route('orders.index')
                ->with('success', 'Order cancelled and balance refunded.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to cancel order: ' . $e->getMessage());
        }
    }
}
