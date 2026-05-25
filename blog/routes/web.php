<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::get('/index', [\App\Http\Controllers\ArtikelController::class, 'index'])->name('home');

Route::middleware(['auth', 'role:admin|editor'])->group(function () {
    Route::get('/artikel/create', [\App\Http\Controllers\ArtikelController::class, 'create'])->name('artikel.create');
    Route::post('/artikel', [\App\Http\Controllers\ArtikelController::class, 'store'])->name('artikel.store');
    Route::get('/artikel/{artikel}/edit', [\App\Http\Controllers\ArtikelController::class, 'edit'])->name('artikel.edit');
    Route::put('/artikel/{artikel}', [\App\Http\Controllers\ArtikelController::class, 'update'])->name('artikel.update');
});

Route::middleware(['auth', 'role:admin|editor'])->group(function () {
    Route::delete('/artikel/{artikel}', [\App\Http\Controllers\ArtikelController::class, 'destroy'])->name('artikel.destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin/users', function () {
        $users = \App\Models\User::with('roles')->paginate(15);
        return view('admin.users', compact('users'));
    })->name('admin.users');
});

Route::get('/artikel/{artikel}', [\App\Http\Controllers\ArtikelController::class, 'show'])->name('artikel.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/dashboard', function () {
    if (auth()->user()->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }

    if (auth()->user()->hasRole('editor')) {
        return redirect()->route('editor.dashboard');
    }

    if (auth()->user()->hasRole('user')) {
        return redirect()->route('user.dashboard');
    }

    abort(403);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:editor'])->group(function () {
    Route::get('/editor/dashboard', function () {
        return view('editor.dashboard');
    })->name('editor.dashboard');
    // Route::resource('branches', BranchesController::class);
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard');
});

require __DIR__.'/auth.php';
