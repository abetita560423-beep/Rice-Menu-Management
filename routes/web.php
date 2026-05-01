<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RiceItemController;
use App\Models\Order;
use App\Models\Payment;
use App\Models\RiceItem;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'riceCount' => RiceItem::count(),
            'orderCount' => Order::count(),
            'paidCount' => Payment::where('status', 'Paid')->count(),
        ]);
    })->name('dashboard');

    Route::resource('rice-items', RiceItemController::class)->except(['show']);
    Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show']);
    Route::resource('payments', PaymentController::class)->only(['index', 'edit', 'update']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
