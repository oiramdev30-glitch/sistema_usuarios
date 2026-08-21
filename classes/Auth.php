<?php
// ==========================================
// Manejo de autenticación y sesiones
// ==========================================
require_once __DIR__ . '/Usuario.php';

// ==========================================
// MÉTODOS DE AUTENTICACIÓN
// Manejan el inicio y cierre de sesión
// ==========================================
class Auth

{
    public static function iniciar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
     // ==========================================
     //Verifica credenciales contra la BD
     //Si son válidas, guarda los datos en $_SESSION
     // ==========================================
    public static function login(string $correo, string $password): bool
    {
        self::iniciar();

        $usuarioModel = new Usuario();
        $datos = $usuarioModel->obtenerPorCorreo($correo);

        if ($datos && password_verify($password, $datos['password'])) {
            $_SESSION['usuario_id'] = $datos['id'];
            $_SESSION['usuario_nombre'] = $datos['nombre'];
            $_SESSION['usuario_correo'] = $datos['correo'];
            $_SESSION['usuario_rol'] = $datos['rol'];
            return true;
        }

        return false;
    }

    public static function logout(): void
    {
        self::iniciar();
        $_SESSION = [];
        session_destroy();
    }

    public static function estaAutenticado(): bool
    {
        self::iniciar();
        return isset($_SESSION['usuario_id']);
    }

    public static function esAdmin(): bool
    {
        self::iniciar();
        return self::estaAutenticado() && $_SESSION['usuario_rol'] === 'admin';
    }

    public static function usuarioActualId(): ?int
    {
        self::iniciar();
        return $_SESSION['usuario_id'] ?? null;
    }

     // ==========================================
     // "Guardia" de seguridad para páginas protegidas
     // Si no hay sesión, redirige al login
     //Se usa en index.php antes de cargar cada controlador
     // ==========================================
    public static function requerirLogin(): void
    {
        self::iniciar();
        if (!self::estaAutenticado()) {
            header('Location: index.php?page=login');
            exit;
        }
    }
     // ==========================================
     // "Guardia" para páginas exclusivas de admin
     // Primero verifica login, luego el rol
     // Si falla, redirige al dashboard con mensaje de error
     // ==========================================
    public static function requerirAdmin(): void
    {
        self::requerirLogin();
        if (!self::esAdmin()) {
            header('Location: index.php?page=dashboard&error=sin_permiso');
            exit;
        }
    }
}
