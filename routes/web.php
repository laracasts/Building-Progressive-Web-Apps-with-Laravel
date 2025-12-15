<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\MeterController;
use App\Http\Controllers\PrecacheManifestController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\PwaManifestController;
use App\Http\Controllers\PwaTokenController;
use App\Http\Controllers\ReadingController;
use App\Http\Controllers\TestPushController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('manifest.json', PwaManifestController::class)->name('pwa.manifest');
Route::get('precache-manifest.json', PrecacheManifestController::class)
    ->name('precache.manifest');

Route::get('/login', [LoginController::class,'show'])->name('login.show');
Route::post('/login', [LoginController::class,'authenticate'])->name('login');
Route::post('/logout', [LoginController::class,'logout'])->name('logout');

Route::view('/offline', 'offline')->name('offline');

Route::get('/health', function() {
    return response()->noContent();
});

Route::middleware(['auth'])->group(function(){
    
    Route::post('/pwa/token', PwaTokenController::class)
        ->name('pwa.token');

    Route::get('/test-push', TestPushController::class)
        ->name('test-push');

    Route::post('/push-subscriptions', [PushSubscriptionController::class, 'store'])
        ->name('push-subscriptions.store');
    Route::delete('/push-subscriptions', [PushSubscriptionController::class, 'destroy'])
        ->name('push-subscriptions.destroy');
    
    Route::get('/', fn()=>redirect()->route('meters.index'));
    Route::resource('meters', MeterController::class);
    Route::post('meters/{meter}/readings', [ReadingController::class, 'store'])->name('meters.readings.store');
    Route::get('meters/{meter}/readings/{reading}/edit', [ReadingController::class, 'edit'])->name('meters.readings.edit');
    Route::put('meters/{meter}/readings/{reading}', [ReadingController::class, 'update'])->name('meters.readings.update');
    Route::delete('meters/{meter}/readings/{reading}', [ReadingController::class, 'destroy'])->name('meters.readings.destroy');
});