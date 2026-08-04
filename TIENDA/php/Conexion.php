<?php
/**
 * Conexión a la base de datos.
 *
 * Lee credenciales de .env mediante config/database.php.
 * NO contiene credenciales hardcoded.
 */
require_once __DIR__ . '/../config/database.php';

$conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conexion->connect_error) {
    if (APP_DEBUG) {
        die('Error de conexión: ' . $conexion->connect_error);
    } else {
        die('Error en la conexión a la base de datos');
    }
}

$conexion->set_charset("utf8mb4");

