<?php

/**
 * BOWO — InfinityFree Entry Point
 * File ini menggantikan public/index.php agar Laravel bisa jalan
 * di hosting yang web root-nya bukan folder public/
 */

// Autoloader Composer
require __DIR__.'/vendor/autoload.php';

// Bootstrap aplikasi Laravel
$app = require_once __DIR__.'/bootstrap/app.php';

// Override path public ke root (bukan /public)
$app->bind('path.public', function() {
    return __DIR__;
});

// Handle HTTP request
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);
