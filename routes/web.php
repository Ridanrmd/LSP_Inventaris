<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'petugas') {
        return redirect()->route('petugas.dashboard');
    } else {
        return redirect()->route('pengguna.dashboard');
    }
})->middleware(['auth'])->name('dashboard');

// Dashboard untuk masing-masing role
Route::get('/admin/dashboard', function () {
    return view('dashboards.admin');
})->middleware(['auth', 'role:admin'])->name('admin.dashboard');

Route::get('/petugas/dashboard', function () {
    return view('dashboards.petugas');
})->middleware(['auth', 'role:petugas'])->name('petugas.dashboard');

Route::get('/pengguna/dashboard', function () {
    return view('dashboards.pengguna');
})->middleware(['auth', 'role:pengguna'])->name('pengguna.dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/items', function () {
        return redirect()->route(auth()->user()->role . '.items.index');
    })->name('items.redirect');

    Route::get('/loans', function () {
        return redirect()->route(auth()->user()->role . '.loans.index');
    })->name('loans.redirect');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:pengguna'])->prefix('pengguna/dashboard')->name('pengguna.')->group(function () {
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
});

Route::middleware(['auth', 'role:petugas'])->prefix('petugas/dashboard')->name('petugas.')->group(function () {
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');
    Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
    Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
    Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::post('/loans/{loan}/approve', [LoanController::class, 'approve'])->name('loans.approve');
    Route::post('/loans/{loan}/reject', [LoanController::class, 'reject'])->name('loans.reject');
    Route::post('/loans/{loan}/return', [LoanController::class, 'returnItem'])->name('loans.return');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin/dashboard')->name('admin.')->group(function () {
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

require __DIR__.'/auth.php';
