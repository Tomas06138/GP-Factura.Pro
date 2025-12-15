<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña - GP-Factura.Pro</title>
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

        .reset-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            width: 380px;
            text-align: center;
        }

        .reset-container h2 {
            margin-bottom: 25px;
            color: #1e1e2d;
        }

        .reset-container label {
            display: block;
            text-align: left;
            margin-top: 12px;
            font-weight: 600;
        }

        .reset-container input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .reset-container button {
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

        .reset-container button:hover {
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

        .error {
            background: #ffe6e6;
            padding: 10px;
            border-left: 4px solid #dc3545;
            margin-bottom: 12px;
            color: #b52b37;
            border-radius: 6px;
        }
    </style>
</head>

<body>
    <div class="reset-container">
        <h2>Restablecer Contraseña</h2>
        <?php if (isset($error) && $error)
            echo "<div class='error'>$error</div>"; ?>
        <?php if (isset($success) && $success)
            echo "<div class='success'>$success</div>"; ?>

        <?php if (!isset($success) || !$success): ?>
            <form method="POST" action="<?= BASE_URL ?>/reset-password">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') ?>">
                <label>Nueva contraseña</label>
                <input id="password" name="password" type="password" required>

                <label>Confirmar contraseña</label>
                <input id="confirm_password" name="confirm_password" type="password" required>

                <button type="submit">Actualizar Contraseña</button>
            </form>
        <?php endif; ?>
    </div>
</body>

</html>