<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PickupController extends Controller
{
    /**
     * Reschedule order from break_1 to break_2
     */
    public function reschedule(Order $order): RedirectResponse
    {
        // Ensure user owns this order
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // Check if order can be rescheduled
        if (!$order->canReschedule()) {
            return back()->with('error', 'Pesanan tidak dapat dijadwal ulang. Hanya pesanan istirahat pertama yang terlambat yang dapat dijadwal ulang.');
        }

        // Reschedule to break_2
        if ($order->rescheduleToBreak2()) {
            return redirect()->route('orders.show', $order)
                ->with('success', 'Pesanan berhasil dijadwal ulang ke Istirahat 2 (12:00). Silakan ambil pesanan sebelum jam 12:30.');
        }

        return back()->with('error', 'Gagal menjadwal ulang pesanan.');
    }

    /**
     * Confirm pickup - mark order as picked up
     */
    public function confirm(Order $order): RedirectResponse
    {
        // Ensure user owns this order or is admin
        if ($order->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403);
        }

        // Check if order is ready to be picked up
        if (!in_array($order->status, [Order::STATUS_READY, Order::STATUS_LATE, Order::STATUS_RESCHEDULED])) {
            return back()->with('error', 'Pesanan tidak dapat diambil. Status: ' . $order->status);
        }

        // Check if already picked up
        if ($order->picked_up_at) {
            return back()->with('info', 'Pesanan sudah diambil pada ' . $order->picked_up_at->format('d/m/Y H:i'));
        }

        // Mark as picked up
        $order->markAsPickedUp();

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil diambil. Selamat menikmati!');
    }

    /**
     * Cancel late order (from break_1 warning modal)
     */
    public function cancelLate(Order $order): RedirectResponse
    {
        // Ensure user owns this order
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // Only allow cancelling late break_1 orders
        if (!($order->pickup_time === Order::PICKUP_BREAK_1 && $order->isLate())) {
            return back()->with('error', 'Hanya pesanan istirahat pertama yang terlambat yang dapat dibatalkan dengan cara ini.');
        }

        try {
            \DB::beginTransaction();

            // Refund balance
            $user = $order->user;
            $balanceBefore = $user->balance;
            $user->increment('balance', $order->total_price);

            // Create refund transaction
            \App\Models\Transaction::create([
                'user_id' => $user->id,
                'type' => 'refund',
                'amount' => $order->total_price,
                'description' => "Refund untuk Order #{$order->id} (Terlambat)",
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceBefore + $order->total_price,
            ]);

            // Cancel order
            $order->cancelOrder();

            \DB::commit();

            return redirect()->route('orders.index')
                ->with('success', 'Pesanan dibatalkan dan saldo dikembalikan.');

        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->with('error', 'Gagal membatalkan pesanan: ' . $e->getMessage());
        }
    }
}
