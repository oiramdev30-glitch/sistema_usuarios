// ============================================
// Validación de formularios y validador de contraseña en tiempo real
// ============================================

(function () {
    'use strict';

    // ============================================
    // VALIDACIÓN DE FORMULARIOS CON BOOTSTRAP 5
    

    const formularios = document.querySelectorAll('.needs-validation, #formLogin');

    Array.from(formularios).forEach(function (formulario) {
        formulario.addEventListener('submit', function (evento) {
            if (!formulario.checkValidity()) {
                evento.preventDefault();
                evento.stopPropagation();
            }
            formulario.classList.add('was-validated');
        }, false);
    });

    // ============================================
    // VALIDADOR DE CONTRASEÑA EN TIEMPO REAL
    // SOLO para formularios de usuario (no login)
    // ============================================

    const passwordInput = document.getElementById('password');
    const passwordStrength = document.getElementById('passwordStrength');

    // Solo ejecutar si existe el contenedor del validador
    if (passwordInput && passwordStrength) {
        passwordInput.addEventListener('input', function () {
            validatePassword(this.value);
        });

        passwordInput.addEventListener('blur', function () {
            validatePassword(this.value);
        });
    }

    function validatePassword(password) {
        const requirements = [
            {
                id: 'minLength',
                label: 'Mínimo 6 caracteres',
                test: password.length >= 6
            },
            {
                id: 'uppercase',
                label: 'Una letra mayúscula',
                test: /[A-Z]/.test(password)
            },
            {
                id: 'lowercase',
                label: 'Una letra minúscula',
                test: /[a-z]/.test(password)
            },
            {
                id: 'number',
                label: 'Un número',
                test: /[0-9]/.test(password)
            },
            {
                id: 'special',
                label: 'Un carácter especial (@, #, $, %, etc.)',
                test: /[!@#$%^&*(),.?":{}|<>]/.test(password)
            }
        ];

        let cumplidos = 0;
        let html = '';

        requirements.forEach(function (req) {
            const isMet = req.test;
            if (isMet) cumplidos++;

            // Icono con Font Awesome
            const icon = isMet 
                ? '<i class="fas fa-check-circle" style="color: #22c55e; font-size: 16px;"></i>' 
                : '<i class="fas fa-times-circle" style="color: #ef4444; font-size: 16px;"></i>';
            
            const color = isMet ? '#22c55e' : '#ef4444';
            const tachado = isMet ? 'text-decoration: line-through; opacity: 0.7;' : '';

            html += `
                <div style="display: flex; align-items: center; gap: 10px; padding: 3px 0; color: ${color};">
                    <span style="width: 20px; text-align: center;">${icon}</span>
                    <span style="font-size: 13px; ${tachado}">
                        ${req.label}
                    </span>
                </div>
            `;
        });

        // Barra de progreso
        const porcentaje = password.length === 0 ? 0 : (cumplidos / requirements.length) * 100;
        let barraColor = '#ef4444';

        if (porcentaje >= 80) barraColor = '#22c55e';
        else if (porcentaje >= 60) barraColor = '#eab308';
        else if (porcentaje >= 40) barraColor = '#f59e0b';

        html += `
            <div style="margin-top: 10px; width: 100%; height: 5px; background: #e5e7eb; border-radius: 4px; overflow: hidden;">
                <div style="width: ${porcentaje}%; height: 100%; background: ${barraColor}; transition: width 0.3s ease; border-radius: 4px;"></div>
            </div>
            <div style="margin-top: 5px; font-size: 12px; color: #6b7280; text-align: right;">
                ${cumplidos} de ${requirements.length} requisitos cumplidos
            </div>
        `;

        passwordStrength.innerHTML = html;
    }

    // ============================================
    // VALIDACIÓN DE CONFIRMACIÓN DE CONTRASEÑA
    // ============================================

    const passwordConfirm = document.getElementById('password_confirm');
    if (passwordConfirm) {
        passwordConfirm.addEventListener('input', function () {
            const password = document.getElementById('password');
            if (password.value !== this.value) {
                this.setCustomValidity('Las contraseñas no coinciden');
                this.classList.add('is-invalid');
            } else {
                this.setCustomValidity('');
                this.classList.remove('is-invalid');
            }
        });
    }

})();