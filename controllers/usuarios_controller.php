<?php
//=========================================
// CRUD completo de usuarios - solo para administradores
// Las acciones se controlan con el parámetro ?accion= en la URL
 //=======================================
require_once __DIR__ . '/../classes/Usuario.php';
require_once __DIR__ . '/../classes/Auth.php';

$usuarioModel = new Usuario();
$accion = $_GET['accion'] ?? 'listar';
$error = '';

switch ($accion) {
    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre   = trim($_POST['nombre'] ?? '');
            $correo   = trim($_POST['correo'] ?? '');
            $password = $_POST['password'] ?? '';
            $rol      = $_POST['rol'] ?? 'usuario';

            if (empty($nombre) || empty($correo) || empty($password)) {
                $error = 'Todos los campos son obligatorios.';
            } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                $error = 'El correo no tiene un formato válido.';
            } elseif (strlen($password) < 6) {
                $error = 'La contraseña debe tener al menos 6 caracteres.';
            } elseif (!in_array($rol, ['admin', 'usuario'], true)) {
                $error = 'Rol inválido.';
            } elseif ($usuarioModel->correoExiste($correo)) {
                $error = 'Ya existe un usuario con ese correo.';
            } else {
                $usuarioModel->crear($nombre, $correo, $password, $rol);
                header('Location: index.php?page=usuarios&exito=creado');
                exit;
            }
        }
        require_once __DIR__ . '/../views/usuarios/form.php';
        break;

    case 'editar':
        $id = (int) ($_GET['id'] ?? 0);
        $usuario = $usuarioModel->obtenerPorId($id);

        if (!$usuario) {
            header('Location: index.php?page=usuarios&error=no_encontrado');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $correo = trim($_POST['correo'] ?? '');
            $rol    = $_POST['rol'] ?? 'usuario';

            if (empty($nombre) || empty($correo)) {
                $error = 'Todos los campos son obligatorios.';
            } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                $error = 'El correo no tiene un formato válido.';
            } elseif ($usuarioModel->correoExiste($correo, $id)) {
                $error = 'Ese correo ya está en uso por otro usuario.';
            } else {
                $usuarioModel->actualizar($id, $nombre, $correo, $rol);

                if (!empty($_POST['password'])) {
                    $usuarioModel->actualizarPassword($id, $_POST['password']);
                }

                header('Location: index.php?page=usuarios&exito=actualizado');
                exit;
            }

            $usuario = ['id' => $id, 'nombre' => $nombre, 'correo' => $correo, 'rol' => $rol];
        }

        require_once __DIR__ . '/../views/usuarios/form.php';
        break;

    case 'eliminar':
        $id = (int) ($_GET['id'] ?? 0);
        if ($id === (int) Auth::usuarioActualId()) {
            header('Location: index.php?page=usuarios&error=auto_eliminar');
            exit;
        }
        $usuarioModel->eliminar($id);
        header('Location: index.php?page=usuarios&exito=eliminado');
        exit;

    // ==========================================
    // LISTADO CON FILTROS, ORDEN Y PAGINACIÓN
    // ==========================================
    default:
        // Leer parámetros de la URL
        $busqueda = trim($_GET['busqueda'] ?? '');
        $filtroRol = $_GET['filtro_rol'] ?? '';
        $ordenColumna = $_GET['orden'] ?? 'id';
        $ordenDireccion = $_GET['dir'] ?? 'DESC';

        $registrosPorPagina = 5;
        $paginaActual = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
        $paginaActual = max(1, $paginaActual);

        // Total de usuarios con los filtros aplicados
        $totalUsuarios = $usuarioModel->contarFiltrados($busqueda, $filtroRol);
        $totalPaginas = ceil($totalUsuarios / $registrosPorPagina);

        // Ajustar página actual si excede el total
        if ($paginaActual > $totalPaginas && $totalPaginas > 0) {
            $paginaActual = $totalPaginas;
        }

        $inicio = ($paginaActual - 1) * $registrosPorPagina;

        // Obtener usuarios filtrados y ordenados
        $usuarios = $usuarioModel->obtenerPaginadosFiltrados(
            $inicio,
            $registrosPorPagina,
            $busqueda,
            $filtroRol,
            $ordenColumna,
            $ordenDireccion
        );

        // Pasar variables a la vista
        require_once __DIR__ . '/../views/usuarios/listar.php';
        break;
}