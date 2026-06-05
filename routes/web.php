<?php

use App\Livewire\Antrian;
use App\Livewire\Dashboard;
use App\Livewire\Kunjungan;
use App\Livewire\Laporan;
use App\Livewire\Login;
use App\Livewire\Pasien;
use App\Livewire\Pembayaran;
use App\Livewire\Pengaturan;
use App\Livewire\Pengguna;
use App\Livewire\Logout;
use Illuminate\Support\Facades\Route;

Route::livewire('/', Login::class)->name('login');

Route::middleware(['auth'])->group(function () {
    Route::livewire('/dashboard', Dashboard::class)->name('app.dashboard');
    Route::livewire('/pasien', Pasien::class)->name('app.pasien');
    Route::livewire('/antrian', Antrian::class)->name('app.antrian');
    Route::livewire('/kunjungan', Kunjungan::class)->name('app.kunjungan');
    Route::livewire('/pembayaran', Pembayaran::class)->name('app.pembayaran');
    Route::livewire('/laporan', Laporan::class)->name('app.laporan');
    Route::livewire('/pengguna', Pengguna::class)->name('app.pengguna');
    Route::livewire('/pengaturan', Pengaturan::class)->name('app.pengaturan');

    Route::livewire('/logout', Logout::class)->name('logout');
});
