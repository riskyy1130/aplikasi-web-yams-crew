<?php

/*
 * Entry point Hostinger (file ini di-upload sebagai public_html/index.php).
 *
 * Kode aplikasi berada di ../laravel (satu level di atas document root),
 * sehingga .env, vendor/, dan storage/ tidak dapat diakses lewat web.
 */

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$appPath = __DIR__.'/../laravel';

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = $appPath.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require $appPath.'/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once $appPath.'/bootstrap/app.php';

$app->handleRequest(Request::capture());
