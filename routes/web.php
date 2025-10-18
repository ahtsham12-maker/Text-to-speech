<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TextToSpeechController;
use App\Http\Controllers\ApiSettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // API Settings
    Route::get('/api-settings', [ApiSettingsController::class, 'index'])->name('api-settings.index');
    Route::post('/api-settings', [ApiSettingsController::class, 'store'])->name('api-settings.store');
    Route::post('/api-settings/test', [ApiSettingsController::class, 'test'])->name('api-settings.test');
    Route::delete('/api-settings', [ApiSettingsController::class, 'destroy'])->name('api-settings.destroy');
    
    // Text-to-Speech
    Route::get('/text-to-speech', [TextToSpeechController::class, 'index'])->name('text-to-speech');
    Route::post('/text-to-speech/generate', [TextToSpeechController::class, 'generate'])->name('text-to-speech.generate');
    Route::get('/text-to-speech/download/{filename}', [TextToSpeechController::class, 'download'])->name('text-to-speech.download');
});

require __DIR__.'/auth.php';
