<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::post('/ocr', [App\Http\Controllers\VisionController::class, 'extractText']);
Route::get('migrate', function () {
    Artisan::call('migrate');
    return "Migrated";
});
