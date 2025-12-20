<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - GP-Factura.Pro</title>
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

        .wrapper {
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

        .back-link {
            margin-top: 24px;
            display: block;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="logo-container">
            <img src="<?= BASE_URL ?>/public/assets/img/logo.jpg" alt="GP-Factura.Pro" class="app-logo">
        </div>

        <h1>Recuperar contraseña</h1>
        <p class="subtitle">Ingresa tu correo para recibir un enlace de recuperación</p>

        <?php if (isset($error) && $error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <?php if (isset($message) && $message): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i> <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/olvido-contrasena">
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <div class="input-container">
                    <input id="email" name="email" type="email" placeholder="correo@ejemplo.com" required>
                </div>
            </div>

            <button type="submit" class="btn-submit">Enviar enlace</button>
        </form>

        <a href="<?= BASE_URL ?>/login" class="back-link">
            <i class="fas fa-arrow-left"></i> Volver al inicio de sesión
        </a>
    </div>
</body>

</html>