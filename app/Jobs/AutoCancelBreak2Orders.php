<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class AutoCancelBreak2Orders implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     * 
     * Auto-cancel break_2 orders that are past 12:30 deadline
     */
    public function handle(): void
    {
        $autoCancelledOrders = Order::where('pickup_time', Order::PICKUP_BREAK_2)
            ->where('picked_up_at', null)
            ->where('pickup_deadline', '<', now())
            ->whereIn('status', [
                Order::STATUS_PENDING,
                Order::STATUS_CONFIRMED,
                Order::STATUS_READY,
                Order::STATUS_LATE
            ])
            ->get();

        foreach ($autoCancelledOrders as $order) {
            $order->autoCancel();
            
            Log::info("Order #{$order->id} auto-cancelled (break_2 deadline: {$order->pickup_deadline})");
            
            // Optionally send notification to user
            // $order->user->notify(new OrderAutoCancelled($order));
        }

        Log::info("AutoCancelBreak2Orders job completed. Cancelled {$autoCancelledOrders->count()} orders.");
    }
}
