<?php

use App\Http\Controllers\OfflineReadingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::middleware(['auth:sanctum', 'ability:sync-offline'])->group(function() {
    Route::post('meters/{meter}/readings', [OfflineReadingController::class, 'store'])->name('api.meters.readings.store');
    Route::put('meters/{meter}/readings/{reading}', [OfflineReadingController::class, 'update'])->name('api.meters.readings.update');
});
