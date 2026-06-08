<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

// Punto de entrada principal de la aplicación Laravel
define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Cargar automáticamente las dependencias instaladas con Composer
require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
// Inicializar Laravel y atender la solicitud del usuario
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
