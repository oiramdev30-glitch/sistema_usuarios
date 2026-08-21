<?php
//================================== 
// El controlador login_controller.php pasa la variable $error
// si hubo fallo en la autenticación
//=====================================
require_once __DIR__ . '/partials/header.php';
?>
<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-5 col-lg-4">
            <div class="login-card">
                <div class="login-icon">
                    <i class="fas fa-user-lock"></i>
                </div>
                <h3 class="text-center">Iniciar Sesión</h3>
                <p class="text-center text-muted small mb-4">Accede al panel de gestión</p>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" id="formLogin" novalidate>
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-envelope me-2"></i>Correo electrónico
                        </label>
                        <input type="email" name="correo" class="form-control" 
                               placeholder="ejemplo@correo.com" required>
                        <div class="invalid-feedback">Ingresa un correo válido.</div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="fas fa-key me-2"></i>Contraseña
                        </label>
                        <input type="password" name="password" class="form-control" 
                               placeholder="••••••••" required>
                        <div class="invalid-feedback">La contraseña es obligatoria.</div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="fas fa-sign-in-alt me-2"></i>Ingresar
                    </button>
                </form>

                <hr class="my-4">
                <p class="text-center text-muted small mb-0">
                    <i class="fas fa-info-circle me-1"></i>
                    Credenciales de prueba: <strong>admin@admin.com</strong> / 123456
                </p>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/partials/footer.php'; ?>