<?php

use App\Livewire\ClinicPortal;
use App\Livewire\Login;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::livewire('/', Login::class)->name('login');

Route::middleware(['auth'])->group(function () {
    Route::livewire('/dashboard', ClinicPortal::class)->name('app.dashboard');
    Route::livewire('/pasien', ClinicPortal::class)->name('app.pasien');
    Route::livewire('/antrian', ClinicPortal::class)->name('app.antrian');
    Route::livewire('/kunjungan', ClinicPortal::class)->name('app.kunjungan');
    Route::livewire('/pembayaran', ClinicPortal::class)->name('app.pembayaran');
    Route::livewire('/laporan', ClinicPortal::class)->name('app.laporan');
    Route::livewire('/pengguna', ClinicPortal::class)->name('app.pengguna');
    Route::livewire('/pengaturan', ClinicPortal::class)->name('app.pengaturan');

    Route::post('/logout', function (Request $request): RedirectResponse {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('app.dashboard');
    })->name('logout');
});
