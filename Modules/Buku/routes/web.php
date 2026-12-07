<?php

use Illuminate\Support\Facades\Route;
use Modules\Buku\Http\Controllers\BukuController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::redirect('buku', '/bukus')->name('buku.alias');
    Route::resource('bukus', BukuController::class)->names('buku');
});
