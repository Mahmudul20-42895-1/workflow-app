<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Auto-clean legacy oversized cookies so mobile Safari recovers automatically without manual cache clear
if (isset($_COOKIE['workflow_session']) || strlen($_SERVER['HTTP_COOKIE'] ?? '') > 3800) {
    foreach ($_COOKIE as $cName => $cVal) {
        if ($cName === 'workflow_session' || strlen((string) $cVal) > 1500) {
            setcookie($cName, '', ['expires' => 1, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax']);
            unset($_COOKIE[$cName]);
        }
    }
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
