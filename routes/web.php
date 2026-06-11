<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/force-git', function (\Illuminate\Http\Request $request) {
    $script = base_path('do_git_backdating.php');
    $arg = $request->has('push') ? 'push' : '';
    $output = shell_exec("php $script $arg 2>&1");
    return "<pre>$output</pre>";
});

Route::middleware('guest')->group(function () {
    Volt::route('login', 'auth.login')->name('login');
    Volt::route('register', 'auth.register')->name('register');
});

Route::get('/', function () {
    if (auth()->check()) {
        return match (auth()->user()->role) {
            'Admin' => redirect()->route('admin.dashboard'),
            'Dokter' => redirect()->route('dokter.dashboard'),
            'Pasien' => redirect()->route('pasien.dashboard'),
            default => redirect()->route('login'),
        };
    }
    return view('landing');
})->name('home');

Route::get('/dashboard', function () {
    return redirect()->route('home');
})->name('dashboard');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', function () {
        return redirect()->route('dashboard');
    })->name('profile.edit');

    Route::post('/logout', function (\Illuminate\Http\Request $request) {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    })->name('logout');

    // Admin Routes
    Route::middleware('can:access-admin')->group(function () {
        Route::get('/admin', \App\Livewire\Admin\Dashboard::class)->name('admin.dashboard');
        Volt::route('/admin/poli', 'admin.poli-index')->name('admin.poli.index');
        Volt::route('/admin/dokter', 'admin.dokter-index')->name('admin.dokter.index');
        Volt::route('/admin/pasien', 'admin.pasien-index')->name('admin.pasien.index');
    });

    // Dokter Routes
    Route::middleware('can:access-dokter')->group(function () {
        Volt::route('/dokter', 'dokter.dashboard')->name('dokter.dashboard');
        Volt::route('/dokter/kunjungan', 'dokter.kunjungan-index')->name('dokter.kunjungan.index');
    });

    // Pasien Routes
    Route::middleware('can:access-pasien')->group(function () {
        Volt::route('/pasien', 'pasien.dashboard')->name('pasien.dashboard');
        Volt::route('/pasien/antrian', 'pasien.antrian-index')->name('pasien.antrian.index');
    });
});

// Public Queue Board (Anyone can view)
Volt::route('/antrian-publik', 'queue.public-board')->name('queue.public');
