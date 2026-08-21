<?php
// ============================================
// Punto de entrada único de la aplicación (Front Controller)
// Todas las peticiones pasan por aquí y se enrutan según ?page=
// ============================================
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Auth.php';

Auth::iniciar();

$pagina = $_GET['page'] ?? 'login';

// ENRUTAMIENTO DE PÁGINAS (Front Controller)
// Cada caso carga un controlador diferente
// Los "guardias" de seguridad se aplican ANTES de cargar
// ============================================
switch ($pagina) {

    // Página pública - no requiere autenticación
    case 'login':
        if (Auth::estaAutenticado()) {
            header('Location: index.php?page=dashboard');
            exit;
        }
        require_once __DIR__ . '/controllers/login_controller.php';
        break;

    case 'logout':
        require_once __DIR__ . '/controllers/logout_controller.php';
        break;

    // Requiere estar logueado (cualquier rol)
    case 'dashboard':
        Auth::requerirLogin();
        require_once __DIR__ . '/controllers/dashboard_controller.php';
        break;
    // Requiere ser administrador (rol = 'admin')
    case 'usuarios':
        Auth::requerirAdmin();
        require_once __DIR__ . '/controllers/usuarios_controller.php';
        break;

    case 'perfil':
        Auth::requerirLogin();
        require_once __DIR__ . '/controllers/perfil_controller.php';
        break;

    default:
        header('Location: index.php?page=login');
        exit;
}