php<?php
require 'functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validaciones básicas
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Todos los campos son obligatorios.';
    } elseif (strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Ingresa un correo válido.';
    } else {
        // Intentar crear usuario
        if (crearUsuario($username, $email, $password)) {
            $success = '¡Cuenta creada! Redirigiendo al login...';
            header("Refresh: 2; url=login.php");
        } else {
            $error = 'El correo ya está registrado.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - Alojamientos</title>
    <link rel="stylesheet" href="css/styles.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* === ESTILOS GLOBALES === */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 1rem;
        }

        /* === FORMULARIO === */
        .register-container {
            background: white;
            padding: 2.3rem;
            border-radius: 18px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
            width: 100%;
            max-width: 440px;
            text-align: center;
        }

        .register-container h2 {
            color: #023e8a;
            margin-bottom: 1.8rem;
            font-size: 1.75rem;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 1.3rem;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #023e8a;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-group input {
            width: 100%;
            padding: 0.9rem;
            border: 1.6px solid #ddd;
            border-radius: 10px;
            font-size: 1rem;
            background: #fafafa;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            border-color: #00b4d8;
            box-shadow: 0 0 0 3px rgba(0, 180, 216, 0.15);
            outline: none;
            background: white;
        }

        button {
            width: 100%;
            padding: 0.9rem;
            background: #0077b6;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 0.8rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 119, 182, 0.3);
        }

        button:hover {
            background: #0096c7;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 119, 182, 0.4);
        }

        /* === MENSAJES === */
        .error {
            background: #ffebee;
            color: #c1121f;
            padding: 0.9rem;
            border-radius: 8px;
            margin-top: 1rem;
            font-size: 0.92rem;
            border: 1px solid #ffcdd2;
        }

        .success {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 0.9rem;
            border-radius: 8px;
            margin-top: 1rem;
            font-size: 0.92rem;
            border: 1px solid #c8e6c9;
        }

        /* === ENLACE VOLVER === */
        .back-link {
            margin-top: 1.8rem;
            display: block;
            color: #0077b6;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: 0.3s;
        }

        .back-link:hover {
            color: #0096c7;
            text-decoration: underline;
        }

        /* === RESPONSIVE === */
        @media (max-width: 480px) {
            .register-container {
                padding: 1.8rem;
                border-radius: 14px;
            }
            .register-container h2 { font-size: 1.55rem; }
        }
    </style>
</head>
<body>

<div class="register-container">
    <h2>Crear cuenta</h2>

    <form method="POST">
        <div class="form-group">
            <label for="username">Nombre de usuario</label>
            <input type="text" id="username" name="username" placeholder="ej: juan123" required minlength="3">
        </div>

        <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" placeholder="tucorreo@ejemplo.com" required>
        </div>

        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Mínimo 6 caracteres" required minlength="6">
        </div>

        <button type="submit">Registrarse</button>

        <?php if (!empty($error)): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <p class="success"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>
    </form>

    <a href="index.php" class="back-link">← Volver al inicio</a>
</div>

</body>
</html>