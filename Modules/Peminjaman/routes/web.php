<?php

use Illuminate\Support\Facades\Route;
use Modules\Peminjaman\Http\Controllers\PeminjamanController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('peminjaman/data', [PeminjamanController::class, 'getData'])->name('peminjaman.data');
    Route::redirect('loans', '/peminjaman')->name('loans.index');
    Route::resource('peminjaman', PeminjamanController::class)->names('peminjaman');
});
