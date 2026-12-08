<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/status', function () {
    try {
        DB::connection()->getPdo();
        $database = [
            'connected' => true,
            'driver' => DB::connection()->getDriverName(),
            'name' => DB::connection()->getDatabaseName(),
            'version' => DB::selectOne('select version() as v')->v,
        ];
    } catch (\Throwable $e) {
        $database = ['connected' => false, 'error' => $e->getMessage()];
    }

    return response()->json([
        'app' => config('app.name'),
        'laravel' => app()->version(),
        'php' => PHP_VERSION,
        'database' => $database,
    ]);
});
