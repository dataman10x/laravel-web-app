<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));
// define('LARAVEL_ROOT', '../laravel_root/');
define('LARAVEL_ROOT', '../');

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/'. LARAVEL_ROOT .'storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/'. LARAVEL_ROOT .'vendor/autoload.php';

// set the public path to this directory
$app = require_once __DIR__.'/'. LARAVEL_ROOT .'bootstrap/app.php';
app()->usePublicPath(__DIR__);
// $app->bind('path.public', function() {
//     return __DIR__;
// });

// Bootstrap Laravel and handle the request...
// (require_once __DIR__.'/'. LARAVEL_ROOT .'bootstrap/app.php')
//     ->handleRequest(Request::capture());
$app->handleRequest(Request::capture());
