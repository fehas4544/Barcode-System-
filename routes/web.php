<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $totalItems = \App\Models\Item::count();
    $totalVariants = \App\Models\ItemVariant::count();
    $recentItems = \App\Models\Item::with('variants')->latest()->take(5)->get();
    
    return view('dashboard', compact('totalItems', 'totalVariants', 'recentItems'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::get('/items/create', [App\Http\Controllers\ItemController::class, 'create'])->name('items.create');
    Route::post('/items', [App\Http\Controllers\ItemController::class, 'store'])->name('items.store');
    Route::get('/items/barcode', [App\Http\Controllers\ItemController::class, 'barcode'])->name('items.barcode');
    
    Route::get('/users', [App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [App\Http\Controllers\UserController::class, 'create'])->name('users.create');
    Route::post('/users', [App\Http\Controllers\UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}', [App\Http\Controllers\UserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit', [App\Http\Controllers\UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [App\Http\Controllers\UserController::class, 'update'])->name('users.update');
});

require __DIR__.'/auth.php';
