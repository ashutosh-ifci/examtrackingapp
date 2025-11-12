<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Application;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Tracking\QRController;
use App\Http\Controllers\Package\PackageController;
use App\Http\Controllers\Package\LocationController;
use App\Http\Controllers\Package\RouteController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::group([
        'prefix' => 'QRScan/',
        'as' => 'QRScan.'
    ], function () {
        Route::get('index', [QRController::class, 'QRScanIndex'])->name('index');
        Route::post('processQrCode', [QRController::class, 'processQrCode'])->name('processQrCode');

    });

    Route::group([
        'prefix' => 'package/managePackage',
        'as' => 'package.managePackage.'
    ], function(){
        Route::get('index', [PackageController::class, 'index'])->name('index');
        Route::post('store', [PackageController::class, 'store'])->name('store');
        Route::match(['get','post'],'trackPackage', [PackageController::class , 'trackPackage'])->name('trackPackage');
        Route::get('generateQrCode/{id}', [PackageController::class, 'generateQrCode'])->name('generateQrCode');
        Route::get('generateQrCode/{id}/download', [PackageController::class, 'generateQrCodeDownload'])->name('generateQrCodeDownload');
    });
    
    Route::group([
        'prefix' => 'package/manageLocation',
        'as' => 'package.manageLocation.'
    ], function(){
        Route::get('index', [LocationController::class, 'index'])->name('index');
        Route::post('store', [LocationController::class, 'store'])->name('store');
    });
    
    Route::group([
        'prefix' => 'package/manageRoute',
        'as' => 'package.manageRoute.'
    ], function(){
        Route::get('index', [RouteController::class, 'index'])->name('index');
        Route::post('store', [RouteController::class, 'store'])->name('store');
        Route::get('waypoints/{id}', [RouteController::class, 'waypoints'])->name('waypoints');
        Route::delete('waypoints/{id}', [RouteController::class, 'deleteWaypoint'])->name('deleteWaypoint');
        Route::post('waypoints/store/{id}', [RouteController::class, 'storeWaypoints'])->name('storeWaypoints');
    });

    

});


Route::get('/qrcode', [QrCodeController::class, 'index']);
Route::post('/generate-qr', [QrCodeController::class, 'generate']);

require __DIR__ . '/auth.php';
