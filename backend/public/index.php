<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// On cPanel this file sits in public_html and the application in a "supra-app" folder beside (or above) it.
// In development the application is the parent folder.
$base = null;
foreach ([__DIR__.'/../supra-app', __DIR__.'/../../supra-app', __DIR__.'/..'] as $candidate) {
    if (is_file($candidate.'/bootstrap/app.php')) {
        $base = realpath($candidate);
        break;
    }
}
if (! $base) {
    http_response_code(500);
    exit('The supra-app folder was not found next to this website folder.');
}

if (file_exists($maintenance = $base.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $base.'/vendor/autoload.php';

$app = require_once $base.'/bootstrap/app.php';
$app->usePublicPath(__DIR__);
$app->handleRequest(Request::capture());
