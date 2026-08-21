<?php
//=======================================
// Tabla con todos los usuarios del sistema
// Con paginación, buscador Y FILTRO POR ROL
//=====================================
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';

// Recuperar parámetros actuales para mantenerlos en enlaces
$busquedaActual = htmlspecialchars($busqueda ?? '');
$filtroRolActual = $filtroRol ?? '';
$ordenColumnaActual = $ordenColumna ?? 'id';
$ordenDireccionActual = $ordenDireccion ?? 'DESC';
$paginaActual = $paginaActual ?? 1;
$totalPaginas = $totalPaginas ?? 1;
$totalUsuarios = $totalUsuarios ?? 0;
?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">
                <i class="fas fa-users text-primary me-2"></i>
                Usuarios
            </h2>
            <p class="text-muted small">
                Mostrando <?= count($usuarios) ?> de <?= $totalUsuarios ?> usuarios
                (Página <?= $paginaActual ?> de <?= $totalPaginas ?>)
            </p>
        </div>
        <a href="index.php?page=usuarios&accion=crear" class="btn btn-success">
            <i class="fas fa-plus me-2"></i> Nuevo Usuario
        </a>
    </div>

    <?php if (isset($_GET['exito'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i> Operación realizada correctamente.
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['error']) && $_GET['error'] === 'auto_eliminar'): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i> No puedes eliminar tu propio usuario.
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['error']) && $_GET['error'] === 'no_encontrado'): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i> El usuario no existe.
        </div>
    <?php endif; ?>

    <!-- ============================================ -->
    <!-- FORMULARIO DE FILTROS (GET)                   -->
    <!-- ============================================ -->
    <form method="GET" action="index.php" class="row mb-3 g-2" id="filtrosForm">
        <input type="hidden" name="page" value="usuarios">
        <!-- Mantener orden y página actual (para no perderlos al filtrar) -->
        <input type="hidden" name="orden" value="<?= $ordenColumnaActual ?>">
        <input type="hidden" name="dir" value="<?= $ordenDireccionActual ?>">
        <input type="hidden" name="pagina" value="1">

        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0">
                    <i class="fas fa-search text-muted"></i>
                </span>
                <input type="text" name="busqueda" class="form-control border-start-0"
                       placeholder="Buscar por nombre o correo..."
                       value="<?= $busquedaActual ?>">
            </div>
        </div>
        <div class="col-md-3">
            <select name="filtro_rol" class="form-select">
                <option value="">Todos los roles</option>
                <option value="admin" <?= $filtroRolActual === 'admin' ? 'selected' : '' ?>>Administradores</option>
                <option value="usuario" <?= $filtroRolActual === 'usuario' ? 'selected' : '' ?>>Usuarios normales</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-search me-1"></i> Filtrar
            </button>
        </div>
        <div class="col-md-2 text-end">
            <span class="badge bg-secondary fs-6 py-2 px-3">
                <?= $totalUsuarios ?> usuarios
            </span>
        </div>
    </form>

    <!-- ============================================ -->
    <!-- TABLA CON ENCABEZADOS ORDENABLES              -->
    <!-- ============================================ -->
    <div class="table-responsive">
        <table class="table table-striped bg-white" id="tablaUsuarios">
            <thead>
                <tr>
                    <th>
                        <a href="?page=usuarios&busqueda=<?= urlencode($busquedaActual) ?>&filtro_rol=<?= urlencode($filtroRolActual) ?>&orden=id&dir=<?= ($ordenColumnaActual=='id' && $ordenDireccionActual=='ASC') ? 'DESC' : 'ASC' ?>&pagina=1"
                           class="text-dark text-decoration-none">
                            ID
                            <?php if ($ordenColumnaActual === 'id'): ?>
                                <span class="ms-1"><?= $ordenDireccionActual === 'ASC' ? '▲' : '▼' ?></span>
                            <?php endif; ?>
                        </a>
                    </th>
                    <th>
                        <a href="?page=usuarios&busqueda=<?= urlencode($busquedaActual) ?>&filtro_rol=<?= urlencode($filtroRolActual) ?>&orden=nombre&dir=<?= ($ordenColumnaActual=='nombre' && $ordenDireccionActual=='ASC') ? 'DESC' : 'ASC' ?>&pagina=1"
                           class="text-dark text-decoration-none">
                            Nombre
                            <?php if ($ordenColumnaActual === 'nombre'): ?>
                                <span class="ms-1"><?= $ordenDireccionActual === 'ASC' ? '▲' : '▼' ?></span>
                            <?php endif; ?>
                        </a>
                    </th>
                    <th>
                        <a href="?page=usuarios&busqueda=<?= urlencode($busquedaActual) ?>&filtro_rol=<?= urlencode($filtroRolActual) ?>&orden=correo&dir=<?= ($ordenColumnaActual=='correo' && $ordenDireccionActual=='ASC') ? 'DESC' : 'ASC' ?>&pagina=1"
                           class="text-dark text-decoration-none">
                            Correo
                            <?php if ($ordenColumnaActual === 'correo'): ?>
                                <span class="ms-1"><?= $ordenDireccionActual === 'ASC' ? '▲' : '▼' ?></span>
                            <?php endif; ?>
                        </a>
                    </th>
                    <th>
                        <a href="?page=usuarios&busqueda=<?= urlencode($busquedaActual) ?>&filtro_rol=<?= urlencode($filtroRolActual) ?>&orden=rol&dir=<?= ($ordenColumnaActual=='rol' && $ordenDireccionActual=='ASC') ? 'DESC' : 'ASC' ?>&pagina=1"
                           class="text-dark text-decoration-none">
                            Rol
                            <?php if ($ordenColumnaActual === 'rol'): ?>
                                <span class="ms-1"><?= $ordenDireccionActual === 'ASC' ? '▲' : '▼' ?></span>
                            <?php endif; ?>
                        </a>
                    </th>
                    <th style="min-width: 120px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($usuarios)): ?>
                <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><strong><?= (int) $u['id'] ?></strong></td>
                    <td><?= htmlspecialchars($u['nombre']) ?></td>
                    <td><?= htmlspecialchars($u['correo']) ?></td>
                    <td>
                        <span class="badge <?= $u['rol'] === 'admin' ? 'bg-danger' : 'bg-secondary' ?>">
                            <?= htmlspecialchars($u['rol']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="index.php?page=usuarios&accion=editar&id=<?= (int) $u['id'] ?>"
                           class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <a href="index.php?page=usuarios&accion=eliminar&id=<?= (int) $u['id'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        <i class="fas fa-search me-2"></i>
                        No se encontraron usuarios con los filtros aplicados.
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- ============================================ -->
    <!-- PAGINACIÓN (mantiene filtros y orden)        -->
    <!-- ============================================ -->
    <?php if ($totalPaginas > 1): ?>
    <nav aria-label="Navegación de páginas" class="mt-3">
        <ul class="pagination justify-content-center">
            <li class="page-item <?= $paginaActual <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=usuarios&busqueda=<?= urlencode($busquedaActual) ?>&filtro_rol=<?= urlencode($filtroRolActual) ?>&orden=<?= $ordenColumnaActual ?>&dir=<?= $ordenDireccionActual ?>&pagina=<?= $paginaActual - 1 ?>">
                    <i class="fas fa-chevron-left"></i>
                </a>
            </li>
            <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                <li class="page-item <?= $i === $paginaActual ? 'active' : '' ?>">
                    <a class="page-link" href="?page=usuarios&busqueda=<?= urlencode($busquedaActual) ?>&filtro_rol=<?= urlencode($filtroRolActual) ?>&orden=<?= $ordenColumnaActual ?>&dir=<?= $ordenDireccionActual ?>&pagina=<?= $i ?>">
                        <?= $i ?>
                    </a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= $paginaActual >= $totalPaginas ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=usuarios&busqueda=<?= urlencode($busquedaActual) ?>&filtro_rol=<?= urlencode($filtroRolActual) ?>&orden=<?= $ordenColumnaActual ?>&dir=<?= $ordenDireccionActual ?>&pagina=<?= $paginaActual + 1 ?>">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </li>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>