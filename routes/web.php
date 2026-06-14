<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified', 'user'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/products', function () {
        return view('products');
    })->name('products');

    Route::get('/categories', function () {
        return view('categories');
    })->name('categories');

    Route::get('/orders', function () {
        return view('orders');
    })->name('orders');

    Route::get('/customers', function () {
        return view('customers');
    })->name('customers');

    Route::get('/reports', function () {
        return view('reports');
    })->name('reports');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/products', function () {
        return view('admin.products');
    })->name('products');

    Route::get('/categories', function () {
        return view('admin.categories');
    })->name('categories');

    Route::get('/orders', function () {
        return view('admin.orders');
    })->name('orders');

    Route::get('/customers', function () {
        return view('admin.customers');
    })->name('customers');

    Route::get('/reports', function () {
        return view('admin.reports');
    })->name('reports');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
