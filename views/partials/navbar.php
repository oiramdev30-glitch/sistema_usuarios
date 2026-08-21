<?php
//===============================
//  El menú se adapta al rol del usuario
//  Los usuarios normales no ven el enlace "Usuarios"
//===========================
?>
<?php if (Auth::estaAutenticado()): ?>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php?page=dashboard">
            <i class="fas fa-crown me-2"></i> Gestión de Usuarios
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= ($_GET['page'] ?? '') === 'dashboard' ? 'active' : '' ?>" 
                       href="index.php?page=dashboard">
                        <i class="fas fa-home me-1"></i> Inicio
                    </a>
                </li>
                <?php if (Auth::esAdmin()): ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($_GET['page'] ?? '') === 'usuarios' ? 'active' : '' ?>" 
                       href="index.php?page=usuarios">
                        <i class="fas fa-users me-1"></i> Usuarios
                    </a>
                </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($_GET['page'] ?? '') === 'perfil' ? 'active' : '' ?>" 
                       href="index.php?page=perfil">
                        <i class="fas fa-user me-1"></i> Mi Perfil
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <span class="text-white-50 me-2">
                    <i class="fas fa-user-circle me-1"></i>
                    <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
                </span>
                <span class="role-badge <?= Auth::esAdmin() ? 'admin' : 'usuario' ?>">
                    <?= htmlspecialchars($_SESSION['usuario_rol']) ?>
                </span>
                <a href="index.php?page=logout" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i> Salir
                </a>
            </div>
        </div>
    </div>
</nav>
<?php endif; ?>