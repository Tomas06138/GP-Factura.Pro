<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - GP-Factura.Pro</title>
    <link rel="stylesheet" href="/GP-Factura.Pro/public/css/style.css">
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

        .recovery-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            width: 380px;
            text-align: center;
        }

        .recovery-container h2 {
            margin-bottom: 25px;
            color: #1e1e2d;
        }

        .recovery-container label {
            display: block;
            text-align: left;
            margin-top: 12px;
            font-weight: 600;
        }

        .recovery-container input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .recovery-container button {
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

        .recovery-container button:hover {
            background: #000;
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
    <div class="recovery-container">
        <h2>Recuperar contraseña</h2>
        <?php if (isset($error) && $error)
            echo "<div class='error' style='background:#ffe6e6;padding:10px;border-left:4px solid #dc3545;margin-bottom:12px;color:#b52b37;border-radius:6px;text-align:left;'>$error</div>"; ?>
        <?php if (isset($message) && $message)
            echo "<div class='success' style='text-align:left;'>$message</div>"; ?>
        <form method="POST" action="<?= BASE_URL ?>/olvido-contrasena">
            <label for="email">Correo electrónico</label>
            <input id="email" name="email" type="email" required>

            <button type="submit">Enviar enlace</button>
        </form>
        <br>
        <a href="<?= BASE_URL ?>/login">← Volver al login</a>
    </div>
</body>

</html>