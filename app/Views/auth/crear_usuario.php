<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario - GP-Factura.Pro</title>
    <link rel="stylesheet" href="/GP-Factura.Pro/public/css/style.css">
    <style>
        body {
            background: #f4f6f8;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .register-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
        }

        .register-container h2 {
            margin-bottom: 25px;
            color: #1e1e2d;
            text-align: center;
        }

        .register-container label {
            display: block;
            margin-top: 12px;
            font-weight: 600;
        }

        .register-container input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .register-container button {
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

        .register-container button:hover {
            background: #000;
        }

        .error {
            background: #ffe6e6;
            padding: 10px;
            border-left: 4px solid #dc3545;
            margin-bottom: 12px;
            color: #b52b37;
            border-radius: 6px;
        }

        .success {
            background: #d4edda;
            padding: 10px;
            border-left: 4px solid #28a745;
            margin-bottom: 12px;
            color: #155724;
            border-radius: 6px;
        }

        .back-link {
            text-align: center;
            margin-top: 15px;
        }

        .back-link a {
            text-decoration: none;
            color: #1e1e2d;
            font-size: 14px;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="register-container">
        <h2>Crear Nueva Cuenta</h2>
        <?php if (isset($error) && $error)
            echo "<div class='error'>$error</div>"; ?>
        <?php if (isset($success) && $success)
            echo "<div class='success'>$success</div>"; ?>
        <form method="POST" action="/GP-Factura.Pro/crear-usuario">
            <label for="nombre_usuario">Nombre de Usuario</label>
            <input id="nombre_usuario" name="nombre_usuario" type="text" required>

            <label for="email">Email</label>
            <input id="email" name="email" type="email" required>

            <label for="password">Contraseña</label>
            <input id="password" name="password" type="password" required>

            <label for="confirm_password">Confirmar Contraseña</label>
            <input id="confirm_password" name="confirm_password" type="password" required>

            <button type="submit">Crear Cuenta</button>
        </form>
        <div class="back-link">
            <a href="/GP-Factura.Pro/login">← Volver al login</a>
        </div>
    </div>
</body>

</html>