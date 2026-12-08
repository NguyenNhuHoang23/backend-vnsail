<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/clear-cache', function () {
    Artisan::call('optimize:clear');

    return response()->json([
        'message' => 'Cache cleared successfully',
        'output' => trim(Artisan::output()),
    ]);
});

Route::get('/migrate', function () {
    Artisan::call('migrate', ['--force' => true]);

    return response()->json([
        'message' => 'Migration completed',
        'output' => trim(Artisan::output()),
    ]);
});
