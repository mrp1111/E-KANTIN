<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    // Pickup time constants
    const PICKUP_BREAK_1 = 'break_1'; // 09:20
    const PICKUP_BREAK_2 = 'break_2'; // 12:00
    
    const PICKUP_TIMES = [
        self::PICKUP_BREAK_1 => '09:20',
        self::PICKUP_BREAK_2 => '12:00',
    ];
    
    const PICKUP_WINDOW_MINUTES = 30;
    
    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_READY = 'ready';
    const STATUS_PICKED_UP = 'picked_up';
    const STATUS_LATE = 'late';
    const STATUS_RESCHEDULED = 'rescheduled';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_AUTO_CANCELLED = 'auto_cancelled';

    protected $fillable = [
        'user_id',
        'total_price',
        'status',
        'notes',
        'order_date',
        'order_time',
        'pickup_time',
        'pickup_datetime',
        'pickup_deadline',
        'picked_up_at',
        'is_rescheduled',
        'warning_count',
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
        'order_date' => 'date',
        'order_time' => 'datetime',
        'pickup_datetime' => 'datetime',
        'pickup_deadline' => 'datetime',
        'picked_up_at' => 'datetime',
        'is_rescheduled' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Check if order is late (past deadline but not picked up)
     */
    public function isLate(): bool
    {
        if ($this->picked_up_at) {
            return false;
        }
        
        return now()->isAfter($this->pickup_deadline);
    }

    /**
     * Check if order can be rescheduled
     * Only break_1 orders can be rescheduled to break_2
     */
    public function canReschedule(): bool
    {
        return $this->pickup_time === self::PICKUP_BREAK_1 
            && !$this->is_rescheduled 
            && $this->isLate()
            && $this->status !== self::STATUS_PICKED_UP
            && $this->status !== self::STATUS_CANCELLED
            && $this->status !== self::STATUS_AUTO_CANCELLED;
    }

    /**
     * Reschedule order from break_1 to break_2
     */
    public function rescheduleToBreak2(): bool
    {
        if (!$this->canReschedule()) {
            return false;
        }

        $pickupTime = Carbon::parse($this->order_date->format('Y-m-d') . ' ' . self::PICKUP_TIMES[self::PICKUP_BREAK_2]);
        
        $this->update([
            'pickup_time' => self::PICKUP_BREAK_2,
            'pickup_datetime' => $pickupTime,
            'pickup_deadline' => $pickupTime->copy()->addMinutes(self::PICKUP_WINDOW_MINUTES),
            'is_rescheduled' => true,
            'status' => self::STATUS_RESCHEDULED,
            'warning_count' => $this->warning_count + 1,
        ]);

        return true;
    }

    /**
     * Mark order as picked up
     */
    public function markAsPickedUp(): void
    {
        $this->update([
            'picked_up_at' => now(),
            'status' => self::STATUS_PICKED_UP,
        ]);
    }

    /**
     * Auto cancel order and return stock
     */
    public function autoCancel(): void
    {
        $this->update([
            'status' => self::STATUS_AUTO_CANCELLED,
        ]);

        // Return stock
        foreach ($this->orderItems as $item) {
            $item->menu->increment('stock', $item->quantity);
        }
    }

    /**
     * Cancel order manually and return stock
     */
    public function cancelOrder(): void
    {
        $this->update([
            'status' => self::STATUS_CANCELLED,
        ]);

        // Return stock
        foreach ($this->orderItems as $item) {
            $item->menu->increment('stock', $item->quantity);
        }
    }

    /**
     * Get pickup time label
     */
    public function getPickupTimeLabel(): string
    {
        return $this->pickup_time === self::PICKUP_BREAK_1 
            ? 'Istirahat 1 (09:20)' 
            : 'Istirahat 2 (12:00)';
    }

    /**
     * Get pickup window end time
     */
    public function getPickupWindowEnd(): string
    {
        return $this->pickup_deadline->format('H:i');
    }

    /**
     * Get status label with color
     */
    public function getStatusBadge(): string
    {
        $badges = [
            self::STATUS_PENDING => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Menunggu</span>',
            self::STATUS_CONFIRMED => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Dikonfirmasi</span>',
            self::STATUS_READY => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Siap Diambil</span>',
            self::STATUS_PICKED_UP => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Sudah Diambil</span>',
            self::STATUS_LATE => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-orange-100 text-orange-800">Terlambat</span>',
            self::STATUS_RESCHEDULED => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">Dijadwal Ulang</span>',
            self::STATUS_CANCELLED => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Dibatalkan</span>',
            self::STATUS_AUTO_CANCELLED => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Dibatalkan Otomatis</span>',
        ];

        return $badges[$this->status] ?? $this->status;
    }
}
