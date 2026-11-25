<?php
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Normalize SCRIPT_NAME/PHP_SELF when root .htaccess internally rewrites
// a subdirectory prefix (e.g. /BODO_BOWO_SABARAHA/BODO_BOWO/*) into public/*
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
if (preg_match('#^(.+)/public/index\.php$#', $scriptName, $matches)) {
    $sub = $matches[1];
    $subQuoted = preg_quote($sub, '#');
    if (
        $sub !== '' &&
        preg_match('#^' . $subQuoted . '(/|$|\?)#', $requestUri) &&
        !preg_match('#^' . $subQuoted . '/public(/|$|\?)#', $requestUri)
    ) {
        $_SERVER['SCRIPT_NAME'] = $sub . '/index.php';
        $_SERVER['PHP_SELF'] = $sub . '/index.php';
    }
}

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->handleRequest(Request::capture());
