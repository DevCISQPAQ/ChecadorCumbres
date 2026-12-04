<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));


// Obtener la URI solicitada
$uri = $_SERVER['REQUEST_URI'] ?? '/';

// // Lista de IPs permitidas para acceder a la raíz "/"
// $allowedIps = [
//     '45.167.92.124',
//     '38.49.130.242',
// ];

// // Obtener IP cliente (puedes mejorar para detectar IP real si usas proxy)
// $clientIp = $_SERVER['REMOTE_ADDR'] ?? '';

// // Bloquear acceso a la raíz "/" si la IP no está permitida
// if ($uri === '/' && !in_array($clientIp, $allowedIps)) {
//     http_response_code(403);
//     echo '<html><head><title>403 Forbidden</title></head><body><h1>Acceso no autorizado</h1><p>No tienes permiso para acceder a esta página.</p></body></html>';
//     exit;
// }

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__ . '/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';

$app->handleRequest(Request::capture());
