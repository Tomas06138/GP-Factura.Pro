<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
    <style>
        body {
            background: #f4f6f8;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            width: 380px;
            text-align: center;
        }

        .login-container h2 {
            margin-bottom: 25px;
            color: #1e1e2d;
        }

        .login-container label {
            display: block;
            text-align: left;
            margin-top: 12px;
            font-weight: 600;
        }

        .login-container input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .login-container button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            border: none;
            border-radius: 6px;
            background: #1e1e2d;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        .login-container button:hover {
            background: #000;
        }

        .error {
            background: #ffe6e6;
            padding: 10px;
            border-left: 4px solid #dc3545;
            margin-bottom: 12px;
            color: #b52b37;
            border-radius: 6px;
            text-align: left;
        }

        .links {
            margin-top: 15px;
            display: flex;
            justify-content: space-between;
            font-size: 13px;
        }

        .links a {
            text-decoration: none;
            color: #1e1e2d;
        }

        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <?php if (isset($error) && $error)
            echo "<div class='error'>$error</div>"; ?>
        <form method="POST" action="<?= BASE_URL ?>/login">
            <label for="usuario">Usuario</label>
            <input id="usuario" name="usuario" type="text" required>

            <label for="password">Contraseña</label>
            <input id="password" name="password" type="password" required>

            <button type="submit">Ingresar</button>

            <div class="links">
                <a href="<?= BASE_URL ?>/olvido-contrasena">¿Olvidaste tu contraseña?</a>
                <a href="<?= BASE_URL ?>/crear-usuario">Crear cuenta</a>
            </div>
        </form>
    </div>
</body>

</html>