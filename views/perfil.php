<?php
//=====================================
// Perfil del usuario actual
// El rol aparece deshabilitado porque no se puede modificar desde aquí
//===================================
require_once __DIR__ . '/partials/header.php';
require_once __DIR__ . '/partials/navbar.php';
?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user-circle me-2"></i>
                    Mi Perfil
                </div>
                <div class="card-body">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($exito)): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <?= htmlspecialchars($exito) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-user me-2"></i>Nombre completo
                            </label>
                            <input type="text" name="nombre" class="form-control" required
                                   value="<?= htmlspecialchars($usuario['nombre']) ?>">
                            <div class="invalid-feedback">El nombre es obligatorio.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-envelope me-2"></i>Correo electrónico
                            </label>
                            <input type="email" name="correo" class="form-control" required
                                   value="<?= htmlspecialchars($usuario['correo']) ?>">
                            <div class="invalid-feedback">Ingresa un correo válido.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-tag me-2"></i>Rol
                            </label>
                            <input type="text" class="form-control" 
                                   value="<?= htmlspecialchars($usuario['rol']) ?>" disabled>
                            <small class="text-muted">El rol no puede ser modificado desde aquí.</small>
                        </div>

                        
                        <!-- CAMPO CONTRASEÑA CON VALIDADOR          -->
                        <!-- type="password" para que se vean puntos -->
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-key me-2"></i>Nueva contraseña
                                <span class="text-muted small">(opcional)</span>
                            </label>
                            <input type="password" name="password" id="password" class="form-control" 
                                minlength="6" placeholder="Mínimo 6 caracteres">
                            <div class="invalid-feedback">Debe tener al menos 6 caracteres.</div>
                            
                            <!-- Contenedor del validador de contraseña -->
                            <div id="passwordStrength" class="mt-2" style="padding: 10px 14px; background: #f8fafc; border-radius: 8px; border: 1px solid #e5e7eb;"></div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Actualizar Perfil
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/partials/footer.php'; ?>