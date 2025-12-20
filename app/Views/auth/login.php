<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingresa a tu cuenta - GP-Factura.Pro</title>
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

        .login-wrapper {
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
            /* Increased from 250px */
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
            position: relative;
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
            transition: border-color 0.2s, box-shadow 0.2s;
            box-sizing: border-box;
            background: #fff;
        }

        .input-container input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(43, 174, 168, 0.1);
        }

        .input-container input::placeholder {
            color: #cbd5e0;
        }

        .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--text-secondary);
            font-size: 18px;
        }

        .forgot-password {
            float: right;
            font-size: 12px;
            font-weight: 500;
            color: var(--primary-color);
            text-decoration: none;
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
            transition: background-color 0.2s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background-color: var(--primary-hover);
        }

        .btn-submit:disabled {
            background-color: #a0aec0;
            cursor: not-allowed;
        }

        .divider {
            margin: 24px 0;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .divider::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 1px;
            background: var(--border-color);
            z-index: 1;
        }

        .divider span {
            background: #fff;
            padding: 0 12px;
            z-index: 2;
            color: var(--text-secondary);
            font-size: 14px;
        }

        .btn-social {
            width: 100%;
            padding: 12px;
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 15px;
            font-weight: 500;
            color: var(--text-main);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 12px;
            transition: background-color 0.2s;
        }

        .btn-social:hover {
            background-color: #f8fafc;
        }

        .btn-social img {
            width: 20px;
            height: 20px;
        }

        .footer-links {
            margin-top: 32px;
            font-size: 14px;
            color: var(--text-secondary);
        }

        .footer-links a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .footer-info {
            margin-top: 12px;
            font-size: 12px;
            color: #a0aec0;
            line-height: 1.5;
        }

        /* Password Requirements Box */
        .requirements-box {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            margin-top: 10px;
            display: none;
            text-align: left;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .requirements-box.active {
            display: block;
        }

        .requirements-box h3 {
            font-size: 14px;
            font-weight: 600;
            margin: 0 0 12px 0;
            color: var(--text-main);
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

        /* Modal for Magic Code/Email */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .modal-overlay.open {
            visibility: visible;
            opacity: 1;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 400px;
            text-align: center;
            position: relative;
        }

        .close-modal {
            position: absolute;
            top: 15px;
            right: 15px;
            cursor: pointer;
            font-size: 20px;
            color: #999;
        }

        .code-inputs {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin: 20px 0;
        }

        .code-inputs input {
            width: 140px;
            height: 50px;
            font-size: 24px;
            text-align: center;
            border: 1px solid var(--border-color);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            letter-spacing: 5px;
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
    <div class="login-wrapper">
        <div class="logo-container">
            <img src="<?= BASE_URL ?>/public/assets/img/logo.jpg" alt="GP-Factura.Pro" class="app-logo">
        </div>

        <h1>Ingresa a tu cuenta</h1>
        <p class="subtitle">Gestión inteligente para tu negocio</p>

        <?php if (isset($error) && $error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <form id="loginForm" method="POST" action="<?= BASE_URL ?>/login">
            <div class="form-group">
                <label for="usuario">Correo electrónico</label>
                <div class="input-container">
                    <input type="email" id="usuario" name="usuario" placeholder="Ingresa tu correo electrónico"
                        required>
                </div>
            </div>

            <div class="form-group">
                <a href="<?= BASE_URL ?>/olvido-contrasena" class="forgot-password">¿Olvidaste tu contraseña?</a>
                <label for="password">Contraseña</label>
                <div class="input-container">
                    <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña" required
                        oncopy="return false" onpaste="return false" oncut="return false">
                    <i class="far fa-eye toggle-password" id="togglePassword"></i>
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

            <button type="submit" class="btn-submit" id="submitBtn">Iniciar Sesión</button>

            <div class="divider">
                <span>o</span>
            </div>

            <a href="<?= BASE_URL ?>/auth/google" class="btn-social" style="text-decoration: none;">
                <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google">
                Iniciar sesión con Google
            </a>

            <button type="button" class="btn-social" id="btnMagicLink">
                <i class="fas fa-magic" style="color: var(--primary-color)"></i>
                Ingresar desde mi correo
            </button>
        </form>

        <div class="footer-links">
            ¿Aún no tienes una cuenta? <a href="<?= BASE_URL ?>/crear-usuario">Regístrate gratis</a>
        </div>

        <p class="footer-info">
            Ingresa con las mismas credenciales a todos los productos de GP-Factura.Pro.
        </p>
    </div>

    <!-- Modal for Magic Link -->
    <div class="modal-overlay" id="magicModal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <div id="stepEmail">
                <h2>Ingresar con Código</h2>
                <p>Te enviaremos un código temporal a tu correo.</p>
                <div class="form-group">
                    <input type="email" id="magicEmail" class="form-control" placeholder="Tu correo electrónico"
                        style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                </div>
                <button class="btn-submit" id="sendCodeBtn">Enviar Código</button>
            </div>

            <div id="stepCode" style="display: none;">
                <h2>Ingresa el Código</h2>
                <p>Revisa tu correo y escribe el código de 6 dígitos.</p>
                <div class="code-inputs" id="otpContainer">
                    <input type="text" maxlength="6" id="otpCode" placeholder="123456">
                </div>
                <button class="btn-submit" id="verifyCodeBtn">Validar e Ingresar</button>
                <p style="font-size: 12px; margin-top: 10px; cursor: pointer; color: var(--primary-color);"
                    id="retryEmail">
                    Cambiar correo
                </p>
            </div>
        </div>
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

        // --- Password Logic ---
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const requirementsBox = document.getElementById('requirementsBox');
        const submitBtn = document.getElementById('submitBtn');
        const loginForm = document.getElementById('loginForm');

        const reqs = {
            length: document.getElementById('req-length'),
            upper: document.getElementById('req-upper'),
            lower: document.getElementById('req-lower'),
            special: document.getElementById('req-special'),
            number: document.getElementById('req-number')
        };

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        passwordInput.addEventListener('focus', () => {
            requirementsBox.classList.add('active');
        });

        // Trim spaces on blur
        passwordInput.addEventListener('blur', () => {
            passwordInput.value = passwordInput.value.trim();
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
                    reqs[key].classList.add('met'); // Turn green
                    reqs[key].querySelector('i').className = 'fas fa-check-circle'; // Ensure check icon
                } else {
                    reqs[key].classList.remove('met');
                    reqs[key].querySelector('i').className = 'fas fa-circle-check'; // Back to circle
                }
            }
        });

        // --- Magic Code Logic ---
        const magicModal = document.getElementById('magicModal');
        const stepEmail = document.getElementById('stepEmail');
        const stepCode = document.getElementById('stepCode');
        const magicEmailInput = document.getElementById('magicEmail');

        document.getElementById('btnMagicLink').addEventListener('click', () => {
            magicModal.classList.add('open');
            stepEmail.style.display = 'block';
            stepCode.style.display = 'none';
        });

        document.querySelector('.close-modal').addEventListener('click', () => {
            magicModal.classList.remove('open');
        });

        document.getElementById('retryEmail').addEventListener('click', () => {
            stepEmail.style.display = 'block';
            stepCode.style.display = 'none';
        });

        document.getElementById('sendCodeBtn').addEventListener('click', async () => {
            const email = magicEmailInput.value.trim();
            if (!email) {
                showToast('Ingresa tu correo', 'error');
                return;
            }

            const btn = document.getElementById('sendCodeBtn');
            btn.disabled = true;
            btn.innerText = 'Enviando...';

            try {
                const res = await fetch('<?= BASE_URL ?>/auth/send-code', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email })
                });
                // In case PHP returns something else (error page), handle text response
                const text = await res.text();
                try {
                    const data = JSON.parse(text);
                    if (data.success) {
                        stepEmail.style.display = 'none';
                        stepCode.style.display = 'block';
                        showToast(data.message, 'success');
                    } else {
                        showToast(data.message, 'error');
                    }
                } catch (e) {
                    console.error("Not JSON:", text);
                    showToast("Error servidor: Recibida respuesta no válida", 'error');
                }
            } catch (e) {
                console.error(e);
                showToast('Error al enviar código', 'error');
            } finally {
                btn.disabled = false;
                btn.innerText = 'Enviar Código';
            }
        });

        document.getElementById('verifyCodeBtn').addEventListener('click', async () => {
            const email = magicEmailInput.value.trim();
            const code = document.getElementById('otpCode').value.trim();

            if (!code) { showToast('Ingresa el código', 'error'); return; }

            try {
                const res = await fetch('<?= BASE_URL ?>/auth/verify-code', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, code })
                });
                const text = await res.text();
                try {
                    const data = JSON.parse(text);
                    if (data.success) {
                        window.location.href = data.redirect;
                    } else {
                        showToast(data.message, 'error');
                    }
                } catch (e) {
                    showToast("Error servidor: Recibida respuesta no válida", 'error');
                }
            } catch (e) {
                showToast('Error al verificar código', 'error');
            }
        });

    </script>
</body>

</html>