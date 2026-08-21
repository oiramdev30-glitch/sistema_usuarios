<?php
//=================================
//  Formulario reutilizable para crear y editar usuarios
//==================================
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';

$esEdicion = isset($usuario);
?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-<?= $esEdicion ? 'edit' : 'user-plus' ?> me-2"></i>
                    <?= $esEdicion ? 'Editar Usuario' : 'Nuevo Usuario' ?>
                </div>
                <div class="card-body">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-user me-2"></i>Nombre completo
                            </label>
                            <input type="text" name="nombre" class="form-control" required
                                   value="<?= htmlspecialchars($usuario['nombre'] ?? '') ?>"
                                   placeholder="Nombre:">
                            <div class="invalid-feedback">El nombre es obligatorio.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-envelope me-2"></i>Correo electrónico
                            </label>
                            <input type="email" name="correo" class="form-control" required
                                   value="<?= htmlspecialchars($usuario['correo'] ?? '') ?>"
                                   placeholder="ejemplo@correo.com">
                            <div class="invalid-feedback">Ingresa un correo válido.</div>
                        </div>

                        <!-- ======================================== -->
                        <!-- CAMPO CONTRASEÑA CON VALIDADOR          -->
                        <!-- type="password" para que se vean puntos -->
                        <!-- ======================================== -->
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-key me-2"></i>Contraseña
                                <?php if ($esEdicion): ?>
                                    <span class="text-muted small">(déjalo vacío para no cambiarla)</span>
                                <?php endif; ?>
                            </label>
                            <input type="password" name="password" id="password" class="form-control" 
                                   minlength="6" <?= $esEdicion ? '' : 'required' ?>
                                   placeholder="<?= $esEdicion ? 'Nueva contraseña (opcional)' : 'Mínimo 6 caracteres' ?>">
                            <div class="invalid-feedback">Debe tener al menos 6 caracteres.</div>
                            
                            <!-- Contenedor del validador de contraseña -->
                            <div id="passwordStrength" class="mt-2" style="padding: 10px 14px; background: #f8fafc; border-radius: 8px; border: 1px solid #e5e7eb;"></div>
                        </div>

                        <!-- Campo de confirmación de contraseña (opcional) -->
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-check-double me-2"></i>Confirmar contraseña
                            </label>
                            <input type="password" name="password_confirm" id="password_confirm" class="form-control" 
                                   placeholder="Repite la contraseña">
                            <div class="invalid-feedback">Las contraseñas no coinciden.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-tag me-2"></i>Rol
                            </label>
                            <select name="rol" class="form-select">
                                <option value="usuario" <?= (($usuario['rol'] ?? '') === 'usuario') ? 'selected' : '' ?>>
                                    Usuario
                                </option>
                                <option value="admin" <?= (($usuario['rol'] ?? '') === 'admin') ? 'selected' : '' ?>>
                                    Administrador
                                </option>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Guardar
                            </button>
                            <a href="index.php?page=usuarios" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>