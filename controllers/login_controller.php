<?php
/**
 * Controlador de login - valida credenciales y gestiona sesiones
 */
require_once __DIR__ . '/../classes/Auth.php';

$error = '';
// ============================================
// PROCESAR EL FORMULARIO DE LOGIN
// Solo se ejecuta cuando se envía por POST
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo   = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($correo) || empty($password)) {
        $error = 'Por favor completa todos los campos.';
    } elseif (Auth::login($correo, $password)) {
        header('Location: index.php?page=dashboard');
        exit;
    } else {
        $error = 'Correo o contraseña incorrectos.';
        // No especificamos si falló correo o contraseña
        // Por seguridad: evita que adivinen qué correos existen
    }
}
// Si es GET o hubo error, mostramos el formulario de login
require_once __DIR__ . '/../views/login.php';