<?php

use Illuminate\Support\Facades\Route;
use Modules\Buku\Http\Controllers\BukuController;

Route::middleware('auth')->group(function () {
    Route::redirect('buku', '/bukus')->name('buku.alias');
    Route::get('bukus', [BukuController::class, 'index'])->name('buku.index');

    Route::middleware('role:admin')->group(function () {
        Route::resource('bukus', BukuController::class)
            ->except(['index', 'show'])
            ->names('buku');
    });
});
