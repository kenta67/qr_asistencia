<?php
/**
 * Router para el servidor web integrado de PHP (php -S).
 * Sirve archivos estáticos de public/ y envía el resto a index.php.
 *
 * Uso: php -S localhost:8000 -t public public/router.php
 */
$path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
if ($path !== '/' && file_exists(__DIR__.$path)) {
    return false;
}
require_once __DIR__.'/index.php';
