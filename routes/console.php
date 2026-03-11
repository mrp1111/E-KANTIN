<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Jobs\CheckLateOrders;
use App\Jobs\AutoCancelBreak2Orders;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule jobs for order pickup management
Schedule::job(new CheckLateOrders)->everyFiveMinutes();
Schedule::job(new AutoCancelBreak2Orders)->everyTenMinutes();
