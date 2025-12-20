<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña - GP-Factura.Pro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        :root {
            --primary-color: #2baea8;
            --primary-hover: #238e89;
            --text-main: #333d47;
            --text-secondary: #6c757d;
            --border-color: #e5e7eb;
            --error-color: #dc3545;
            --success-color: #28a745;
        }

        body {
            background-color: #ffffff;
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: var(--text-main);
        }

        .reset-wrapper {
            width: 100%;
            max-width: 440px;
            padding: 20px;
            text-align: center;
        }

        .logo-container {
            margin-bottom: 24px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            gap: 8px;
        }

        .app-logo {
            max-width: 320px;
            height: auto;
            object-fit: contain;
            image-rendering: -webkit-optimize-contrast;
        }

        h1 {
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 8px 0;
            color: #1a202c;
        }

        .subtitle {
            font-size: 15px;
            color: var(--text-secondary);
            margin-bottom: 32px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .input-container {
            position: relative;
        }

        .input-container input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
            background: #fff;
        }

        .input-container input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(43, 174, 168, 0.1);
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #a0aec0;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: var(--primary-color);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
        }

        .requirements-box {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            margin-top: 10px;
            display: none;
            text-align: left;
        }

        .requirements-box.active {
            display: block;
        }

        .requirement {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }

        .requirement i {
            font-size: 14px;
            color: #cbd5e0;
        }

        .requirement.met i {
            color: var(--success-color);
        }

        .requirement.met {
            color: var(--text-main);
        }

        .error-message {
            background: #fff5f5;
            color: var(--error-color);
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
            border-left: 4px solid var(--error-color);
            text-align: left;
        }

        .success-message {
            background: #f0fff4;
            color: var(--success-color);
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
            border-left: 4px solid var(--success-color);
            text-align: left;
        }

        /* Custom Toast Notification */
        .toast-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #fff;
            padding: 16px 24px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 2000;
            transform: translateX(120%);
            transition: transform 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            font-size: 14px;
            font-weight: 500;
            max-width: 320px;
        }

        .toast-notification.show {
            transform: translateX(0);
        }

        .toast-notification.success {
            border-left: 4px solid var(--success-color);
            color: var(--text-main);
        }

        .toast-notification.success i {
            color: var(--success-color);
        }

        .toast-notification.error {
            border-left: 4px solid var(--error-color);
            color: var(--text-main);
        }

        .toast-notification.error i {
            color: var(--error-color);
        }
    </style>
</head>

<body>
    <div class="reset-wrapper">
        <div class="logo-container">
            <img src="<?= BASE_URL ?>/public/assets/img/logo.jpg" alt="GP-Factura.Pro" class="app-logo">
        </div>

        <h1>Restablecer Contraseña</h1>
        <p class="subtitle">Ingresa tu nueva contraseña a continuación</p>

        <?php if (isset($error) && $error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <?php if (isset($success) && $success): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i> <?= $success ?>
            </div>
        <?php else: ?>
            <form id="resetForm" method="POST" action="<?= BASE_URL ?>/reset-password">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') ?>">

                <div class="form-group">
                    <label for="password">Nueva contraseña</label>
                    <div class="input-container">
                        <input type="password" id="password" name="password" placeholder="Ingresa tu nueva contraseña"
                            required oncopy="return false" onpaste="return false" oncut="return false">
                        <i class="fas fa-eye toggle-password" onclick="togglePassword('password', this)"></i>
                    </div>

                    <div class="requirements-box" id="requirementsBox">
                        <h3>Tu contraseña requiere:</h3>
                        <div class="requirement" id="req-length">
                            <i class="fas fa-circle-check"></i> Mínimo 8 caracteres
                        </div>
                        <div class="requirement" id="req-upper">
                            <i class="fas fa-circle-check"></i> 1 mayúscula
                        </div>
                        <div class="requirement" id="req-lower">
                            <i class="fas fa-circle-check"></i> 1 minúscula
                        </div>
                        <div class="requirement" id="req-special">
                            <i class="fas fa-circle-check"></i> 1 carácter especial (Ej.: !#.$,%)
                        </div>
                        <div class="requirement" id="req-number">
                            <i class="fas fa-circle-check"></i> 1 número
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirmar contraseña</label>
                    <div class="input-container">
                        <input type="password" id="confirm_password" name="confirm_password"
                            placeholder="Repite tu nueva contraseña" required oncopy="return false" onpaste="return false"
                            oncut="return false">
                        <i class="fas fa-eye toggle-password" onclick="togglePassword('confirm_password', this)"></i>
                    </div>
                </div>

                <button type="submit" class="btn-submit" id="submitBtn">Actualizar Contraseña</button>
            </form>
        <?php endif; ?>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast" class="toast-notification">
        <i class="fas"></i>
        <span id="toastMessage"></span>
    </div>

    <script>
        // Toast Notification Logic
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const msgSpan = document.getElementById('toastMessage');
            const icon = toast.querySelector('i');

            msgSpan.innerText = message;
            toast.className = `toast-notification ${type} show`;

            if (type === 'success') {
                icon.className = 'fas fa-check-circle';
            } else {
                icon.className = 'fas fa-exclamation-circle';
            }

            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        const passwordInput = document.getElementById('password');
        const requirementsBox = document.getElementById('requirementsBox');
        const resetForm = document.getElementById('resetForm');

        const reqs = {
            length: document.getElementById('req-length'),
            upper: document.getElementById('req-upper'),
            lower: document.getElementById('req-lower'),
            special: document.getElementById('req-special'),
            number: document.getElementById('req-number')
        };

        // Trim spaces logic
        if (passwordInput) {
            passwordInput.addEventListener('blur', () => {
                passwordInput.value = passwordInput.value.trim();
            });

            passwordInput.addEventListener('focus', () => {
                requirementsBox.classList.add('active');
            });

            passwordInput.addEventListener('input', () => {
                const val = passwordInput.value;
                const checks = {
                    length: val.length >= 8,
                    upper: /[A-Z]/.test(val),
                    lower: /[a-z]/.test(val),
                    special: /[!@#$%^&*(),.?":{}|<>]/.test(val),
                    number: /[0-9]/.test(val)
                };

                for (const [key, met] of Object.entries(checks)) {
                    if (met) {
                        reqs[key].classList.add('met');
                        reqs[key].querySelector('i').className = 'fas fa-check-circle';
                    } else {
                        reqs[key].classList.remove('met');
                        reqs[key].querySelector('i').className = 'fas fa-circle-check';
                    }
                }
            });
        }

        if (resetForm) {
            resetForm.addEventListener('submit', function (e) {
                const val = passwordInput.value;
                const checks = {
                    length: val.length >= 8,
                    upper: /[A-Z]/.test(val),
                    lower: /[a-z]/.test(val),
                    special: /[!@#$%^&*(),.?":{}|<>]/.test(val),
                    number: /[0-9]/.test(val)
                };

                const allMet = Object.values(checks).every(v => v);

                if (!allMet) {
                    e.preventDefault();
                    showToast('La contraseña no cumple con los requisitos mínimos.', 'error');
                }
            });
        }
    </script>
</body>

</html>