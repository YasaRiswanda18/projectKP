<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\GrafikController;
use App\Http\Controllers\SettingsController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard', ['title' => 'Dashboard']);
})->name('dashboard');

Route::get('/dashboard/fullscreen', function () {
    return view('dashboard-fullscreen');
})->name('dashboard.fullscreen');

Route::resource('agenda', AgendaController::class);
Route::resource('grafik', GrafikController::class);

// Tambahan routes untuk Grafik
Route::patch('grafik/{grafik}/toggle-status', [GrafikController::class, 'toggleStatus'])->name('grafik.toggle-status');
Route::post('grafik/bulk-import', [GrafikController::class, 'bulkImport'])->name('grafik.bulk-import');
Route::post('grafik/duplicate-year', [GrafikController::class, 'duplicateToYear'])->name('grafik.duplicate-year');

// Pengaturan Menu - Updated Routes
Route::prefix('pengaturan')->name('settings.')->group(function () {
    // Main settings page
    Route::get('/', [SettingsController::class, 'index'])->name('index');
    
    // Individual setting updates (for auto-save)
    Route::post('/toggle-fullscreen', [SettingsController::class, 'toggleFullscreen'])->name('toggle-fullscreen');
    Route::post('/update-music', [SettingsController::class, 'updateMusic'])->name('update-music');
    Route::post('/update-scroll-speed', [SettingsController::class, 'updateScrollSpeed'])->name('update-scroll-speed');
    Route::post('/update-theme', [SettingsController::class, 'updateTheme'])->name('update-theme');
    
    // Utility routes
    Route::get('/get-settings', [SettingsController::class, 'getSettings'])->name('get');
    Route::post('/reset', [SettingsController::class, 'resetSettings'])->name('reset');
    
    // Music-related routes
    Route::post('/test-autoplay', [SettingsController::class, 'testMusicAutoplay'])->name('test-autoplay');
    Route::post('/upload-music', [SettingsController::class, 'uploadCustomMusic'])->name('upload-music');
    
    // Legacy routes for backward compatibility
    Route::post('/fullscreen', [SettingsController::class, 'toggleFullscreen'])->name('fullscreen');
    Route::post('/music', [SettingsController::class, 'updateMusic'])->name('music');
    Route::post('/scroll-speed', [SettingsController::class, 'updateScrollSpeed'])->name('scroll-speed');
    Route::post('/theme', [SettingsController::class, 'updateTheme'])->name('theme');
});

// API Routes for AJAX calls
Route::prefix('api/settings')->name('api.settings.')->group(function () {
    Route::get('/current', [SettingsController::class, 'getSettings'])->name('current');
    Route::post('/update-all', function(\Illuminate\Http\Request $request) {
        // Bulk update all settings
        $settings = $request->validate([
            'fullscreen_mode' => 'boolean',
            'auto_music' => 'boolean', 
            'music_volume' => 'integer|min:0|max:100',
            'auto_scroll_speed' => 'integer|min:1000|max:10000',
            'theme_mode' => 'in:light,dark,auto'
        ]);
        
        foreach($settings as $key => $value) {
            \Illuminate\Support\Facades\Session::put($key, $value);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Semua pengaturan berhasil disimpan',
            'settings' => $settings
        ]);
    })->name('update-all');
});

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

