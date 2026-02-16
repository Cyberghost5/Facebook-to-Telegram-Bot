<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
if (file_exists($autoload = __DIR__.'/../vendor/autoload.php')) {
    require $autoload;
} else {
    die('
    <!DOCTYPE html>
    <html>
    <head>
        <title>FB-TG Bot Dashboard - Setup Required</title>
        <style>
            body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
            h1 { color: #e74c3c; }
            .step { background: #f8f9fa; padding: 15px; margin: 10px 0; border-left: 4px solid #3498db; }
            code { background: #333; color: #fff; padding: 2px 6px; border-radius: 3px; }
        </style>
    </head>
    <body>
        <h1>⚠️ Setup Required</h1>
        <p>Please run the setup script first:</p>
        <div class="step">
            <strong>Step 1:</strong> Run setup script<br>
            <code>setup.bat</code>
        </div>
        <div class="step">
            <strong>Step 2:</strong> Or manually install:<br>
            <code>composer install</code>
        </div>
    </body>
    </html>
    ');
}

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
