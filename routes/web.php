<?php

use App\Http\Controllers\KasController;

Route::get('/', [KasController::class, 'index']);
Route::post('/member/store', [KasController::class, 'storeMember']);
Route::put('/member/update/{id}', [KasController::class, 'updateMember']);
Route::delete('/member/delete/{id}', [KasController::class, 'destroyMember']);
Route::post('/transaction/store', [KasController::class, 'storeTransaction']);
