<?php
//=====================================
// El ID del usuario SIEMPRE viene de la sesión, no de la URL
// Esto evita que alguien edite perfiles ajenos manipulando la URL
//========================================
require_once __DIR__ . '/../classes/Usuario.php';
require_once __DIR__ . '/../classes/Auth.php';

$usuarioModel = new Usuario();
$id = Auth::usuarioActualId();
$usuario = $usuarioModel->obtenerPorId($id);
$error = '';
$exito = '';

// ============================================
// PROCESAR ACTUALIZACIÓN DEL PERFIL
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre        = trim($_POST['nombre'] ?? '');
    $correo        = trim($_POST['correo'] ?? '');
    $passwordNueva = $_POST['password'] ?? '';

    if (empty($nombre) || empty($correo)) {
        $error = 'El nombre y el correo son obligatorios.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = 'El correo no tiene un formato válido.';
    } elseif ($usuarioModel->correoExiste($correo, $id)) {
        $error = 'Ese correo ya está en uso.';
    } elseif (!empty($passwordNueva) && strlen($passwordNueva) < 6) {
        $error = 'La nueva contraseña debe tener al menos 6 caracteres.';
    } else {
        $usuarioModel->actualizar($id, $nombre, $correo, $usuario['rol']);
        // Actualizamos también la sesión para que el navbar
        // muestre el nombre nuevo sin cerrar sesión

        if (!empty($passwordNueva)) {
            $usuarioModel->actualizarPassword($id, $passwordNueva);
        }

        $_SESSION['usuario_nombre'] = $nombre;
        $_SESSION['usuario_correo'] = $correo;

        $exito = 'Perfil actualizado correctamente.';
        $usuario = $usuarioModel->obtenerPorId($id);
    }
}

require_once __DIR__ . '/../views/perfil.php';