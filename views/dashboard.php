<?php
//======================
// Panel principal después del login
//========================
require_once __DIR__ . '/partials/header.php';
require_once __DIR__ . '/partials/navbar.php';
?>
<div class="container py-4">
    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold mb-1">
                <i class="fas fa-chart-pie text-primary me-2"></i>
                Panel de Control
            </h1>
            <p class="text-muted">
                Bienvenido de vuelta, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
            </p>
        </div>
        <div>
            <span class="role-badge <?= Auth::esAdmin() ? 'admin' : 'usuario' ?>">
                <i class="fas fa-<?= Auth::esAdmin() ? 'crown' : 'user' ?> me-1"></i>
                <?= htmlspecialchars($_SESSION['usuario_rol']) ?>
            </span>
        </div>
    </div>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'sin_permiso'): ?>
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle me-2"></i>
            No tienes permiso para acceder a esa sección.
        </div>
    <?php endif; ?>

    <!-- Tarjetas de acceso rápido -->
    <div class="row g-4">
        <?php if (Auth::esAdmin()): ?>
        <div class="col-md-6 col-lg-4">
            <div class="dashboard-card">
                <div class="card-icon primary">
                    <i class="fas fa-users"></i>
                </div>
                <h5 class="fw-bold">Gestión de Usuarios</h5>
                <p class="text-muted small">Crea, edita y elimina usuarios del sistema.</p>
                <a href="index.php?page=usuarios" class="btn btn-primary btn-sm mt-2">
                    <i class="fas fa-arrow-right me-1"></i> Ir a Usuarios
                </a>
            </div>
        </div>
        <?php endif; ?>

        <div class="col-md-6 col-lg-4">
            <div class="dashboard-card">
                <div class="card-icon success">
                    <i class="fas fa-user-cog"></i>
                </div>
                <h5 class="fw-bold">Mi Perfil</h5>
                <p class="text-muted small">Consulta y actualiza tus propios datos.</p>
                <a href="index.php?page=perfil" class="btn btn-success btn-sm mt-2">
                    <i class="fas fa-arrow-right me-1"></i> Ver mi perfil
                </a>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="dashboard-card">
                <div class="card-icon warning">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <h5 class="fw-bold">Cerrar Sesión</h5>
                <p class="text-muted small">Finaliza tu sesión de forma segura.</p>
                <a href="index.php?page=logout" class="btn btn-warning btn-sm mt-2">
                    <i class="fas fa-arrow-right me-1"></i> Salir
                </a>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/partials/footer.php'; ?>