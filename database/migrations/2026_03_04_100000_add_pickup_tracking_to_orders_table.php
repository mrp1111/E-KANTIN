<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->date('order_date')->after('user_id')->nullable();
            $table->time('order_time')->after('order_date')->nullable();
            $table->string('pickup_time')->after('order_time')->nullable()->comment('break_1: 09:20, break_2: 12:00');
            $table->dateTime('pickup_datetime')->after('pickup_time')->nullable();
            $table->dateTime('pickup_deadline')->after('pickup_datetime')->nullable()->comment('Pickup time + 30 minutes');
            $table->dateTime('picked_up_at')->nullable()->after('pickup_deadline');
            $table->boolean('is_rescheduled')->default(false)->after('picked_up_at');
            $table->integer('warning_count')->default(0)->after('is_rescheduled');
        });

        // For SQLite compatibility, we drop and recreate the status column
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('status')->default('pending')->after('total_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'order_date',
                'order_time',
                'pickup_time',
                'pickup_datetime',
                'pickup_deadline',
                'picked_up_at',
                'is_rescheduled',
                'warning_count'
            ]);
        });
    }
};
