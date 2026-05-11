<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// 1. Check if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// 2. Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// 3. Run the application...
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());