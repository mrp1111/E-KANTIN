<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PickupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public Menu View
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');

// Authenticated User Routes
use App\Http\Controllers\SaldoController;
use App\Http\Controllers\DummyPaymentController;
Route::middleware(['auth', 'verified'])->group(function () {
    // User Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // User Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
    
    // Pickup Management
    Route::post('/orders/{order}/reschedule', [PickupController::class, 'reschedule'])->name('orders.reschedule');
    Route::post('/orders/{order}/confirm-pickup', [PickupController::class, 'confirm'])->name('orders.confirmPickup');
    Route::post('/orders/{order}/cancel-late', [PickupController::class, 'cancelLate'])->name('orders.cancelLate');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Saldo Top Up
    Route::post('/saldo/topup', [SaldoController::class, 'topup'])->name('saldo.topup');

    // Dummy QRIS Payment (Topup Dummy)
    Route::post('/saldo/dummy-qris', [DummyPaymentController::class, 'qris'])->name('saldo.dummyqris');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Categories Management
    Route::resource('categories', CategoryController::class);
    
    // Menus Management
    Route::resource('menus', AdminMenuController::class);
    
    // Orders Management
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    
    // Users Management
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/topup', [UserController::class, 'topup'])->name('users.topup');
    
    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

require __DIR__.'/auth.php';
