<?php
// ============================================
// CONFIGURACIÓN GLOBAL DE LA APLICACIÓN
// Cambiar aquí si se mueve a otro servidor
// ============================================

// Modo desarrollo: muestra todos los errores
// En producción, cambiar a 0 y usar logs
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('DB_HOST', 'localhost');
// ============================================
// DATOS DE CONEXIÓN A MYSQL
// ============================================
define('DB_NAME', 'gestion_usuarios');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

date_default_timezone_set('America/Mexico_City');