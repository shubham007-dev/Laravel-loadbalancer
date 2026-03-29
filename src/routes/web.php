<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return response()->json([
        'app' => 'Laravel Load Balancer',
        'server_name' => gethostname(),
        'server_ip' => gethostbyname(gethostname()),
        'timestamp' => now()->toDateTimeString(),
        'php_version' => phpversion(),
        'laravel_version' => app()->version(),
        'environment' => app()->environment(),

        'redis_status' => Cache::store('redis')->put('test', 'working', 10) ? 'connected' : 'failed',

        'message' => 'Load balancing working perfectly'
    ], 200, [], JSON_PRETTY_PRINT);
});