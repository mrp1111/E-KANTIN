<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CheckLateOrders implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Find orders that are past their deadline but not picked up
        $lateOrders = Order::where('picked_up_at', null)
            ->where('pickup_deadline', '<', now())
            ->whereIn('status', [
                Order::STATUS_PENDING,
                Order::STATUS_CONFIRMED,
                Order::STATUS_READY
            ])
            ->get();

        foreach ($lateOrders as $order) {
            // Mark as late
            $order->update(['status' => Order::STATUS_LATE]);
            
            Log::info("Order #{$order->id} marked as late for user #{$order->user_id}");
            
            // If it's break_2, auto-cancel
            if ($order->pickup_time === Order::PICKUP_BREAK_2) {
                $order->autoCancel();
                Log::info("Order #{$order->id} auto-cancelled (break_2 deadline passed)");
                
                // Optionally send notification to user here
                // $order->user->notify(new OrderAutoCancelled($order));
            }
        }

        Log::info("CheckLateOrders job completed. Processed {$lateOrders->count()} orders.");
    }
}
