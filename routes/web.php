<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CctvController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes - CCTV Ticketing System PTBA
|--------------------------------------------------------------------------
*/

// Auth Routes (Login & Logout)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);

// Protected Web Routes (Requires Authentication)
Route::middleware('auth')->group(function () {
    Route::get('/', [CctvController::class, 'dashboard'])->name('dashboard');
    Route::get('/cctv', [CctvController::class, 'index'])->name('cctv.index');
    Route::post('/cctv/store', [CctvController::class, 'store'])->name('cctv.store');
    Route::post('/cctv/quick-update', [CctvController::class, 'quickUpdate'])->name('cctv.quick_update');
    Route::delete('/cctv/{id}', [CctvController::class, 'destroy'])->name('cctv.destroy');
    Route::get('/cctv/export-excel', [CctvController::class, 'exportExcel'])->name('cctv.export_excel');
    Route::post('/cctv/import-excel', [CctvController::class, 'importExcel'])->name('cctv.import_excel');
    Route::get('/cctv/download-template', [CctvController::class, 'downloadTemplate'])->name('cctv.download_template');
    Route::post('/cctv/capture/{id}', [CctvController::class, 'captureSnapshot'])->name('cctv.capture');
    Route::post('/cctv/batch-capture', [CctvController::class, 'batchCapture'])->name('cctv.batch_capture');

    // Log Aktivitas
    Route::get('/activities', [ActivityLogController::class, 'index'])->name('activities.index');
    Route::post('/activities/store', [ActivityLogController::class, 'store'])->name('activities.store');
    Route::delete('/activities/{id}', [ActivityLogController::class, 'destroy'])->name('activities.destroy');

    // Laporan PM
    Route::get('/reports', [CctvController::class, 'reports'])->name('reports.index');
    Route::get('/reports/print', [CctvController::class, 'printReport'])->name('reports.print');
});

// API, Bookmarklet & Automation Endpoints (Open for bot integrations / sync)
Route::match(['GET', 'POST'], '/cctv/sync-downloads', [CctvController::class, 'syncDownloads'])->name('cctv.sync_downloads');
Route::options('/cctv/sync-downloads', function () {
    return response('', 200)
        ->header('Access-Control-Allow-Origin', '*')
        ->header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')
        ->header('Access-Control-Allow-Headers', '*')
        ->header('Access-Control-Allow-Private-Network', 'true');
});
Route::match(['GET', 'POST'], '/api/cctv/bot-command', [CctvController::class, 'botCommand'])->name('cctv.bot_command');
Route::match(['GET', 'POST'], '/api/cctv/bot-progress', [CctvController::class, 'botProgress'])->name('cctv.bot_progress');
Route::options('/api/cctv/bot-command', function () {
    return response('', 200)->header('Access-Control-Allow-Origin', '*')->header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')->header('Access-Control-Allow-Headers', '*')->header('Access-Control-Allow-Private-Network', 'true');
});
Route::options('/api/cctv/bot-progress', function () {
    return response('', 200)->header('Access-Control-Allow-Origin', '*')->header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')->header('Access-Control-Allow-Headers', '*')->header('Access-Control-Allow-Private-Network', 'true');
});

Route::get('/hikcentral-bot.js', function () {
    $file = public_path('hikcentral_bot.js');
    return response(file_get_contents($file), 200, [
        'Content-Type' => 'application/javascript',
        'Access-Control-Allow-Origin' => '*',
        'Access-Control-Allow-Methods' => 'GET, OPTIONS',
        'Access-Control-Allow-Private-Network' => 'true',
    ]);
});

Route::post('/api/cctv/upload-snapshot', [CctvController::class, 'uploadSnapshot'])->name('cctv.upload_snapshot');
Route::post('/cctv/upload-snapshot', [CctvController::class, 'uploadSnapshot']);
Route::post('/cctv/upload-image-file', [CctvController::class, 'uploadImageFile'])->name('cctv.upload_image_file');
Route::options('/api/cctv/upload-snapshot', function () {
    return response('', 200)
        ->header('Access-Control-Allow-Origin', '*')
        ->header('Access-Control-Allow-Methods', 'POST, OPTIONS')
        ->header('Access-Control-Allow-Headers', '*')
        ->header('Access-Control-Allow-Private-Network', 'true');
});
Route::options('/cctv/upload-snapshot', function () {
    return response('', 200)
        ->header('Access-Control-Allow-Origin', '*')
        ->header('Access-Control-Allow-Methods', 'POST, OPTIONS')
        ->header('Access-Control-Allow-Headers', '*')
        ->header('Access-Control-Allow-Private-Network', 'true');
});
