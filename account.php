<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require 'functions.php';

// SIEMPRE array (incluso vacío)
$alojamientos = getAlojamientosUsuario($_SESSION['user_id']) ?? [];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Reservas</title>
    <link rel="stylesheet" href="css/styles.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        header {
            background: #0077b6;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        header h1 { font-size: 1.4rem; }
        nav a {
            color: white;
            text-decoration: none;
            margin-left: 1rem;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: 0.3s;
        }
        nav a:hover { background: rgba(255,255,255,0.2); }
        main {
            max-width: 1100px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .welcome {
            background: white;
            padding: 1.5rem;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.07);
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
            color: #023e8a;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 1.2rem;
        }
        .card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: 0.3s;
        }
        .card:hover { transform: translateY(-5px); }
        .card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }
        .card-info { padding: 1rem; }
        .card-info h3 {
            font-size: 1.1rem;
            color: #023e8a;
            margin-bottom: 0.4rem;
        }
        .card-info .price {
            font-weight: 700;
            color: #0077b6;
            font-size: 1.15rem;
        }
        .cancel-btn {
            background: #e63946;
            color: white;
            border: none;
            padding: 0.6rem;
            width: 100%;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 0.8rem;
            transition: 0.3s;
        }
        .cancel-btn:hover { background: #c1121f; }
        .empty {
            text-align: center;
            padding: 3rem;
            color: #888;
            background: white;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.07);
            font-size: 1.1rem;
        }
        @media (max-width: 768px) {
            .grid { grid-template-columns: 1fr; }
            header { flex-direction: column; gap: 1rem; text-align: center; }
        }
    </style>
</head>
<body>

<header>
    <h1>Mis Reservas</h1>
    <nav>
        <a href="index.php">Explorar</a>
        <a href="logout.php">Salir</a>
    </nav>
</header>

<main>
    <div class="welcome">
        Hola, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>! Aquí están tus reservas.
    </div>

    <?php if (empty($alojamientos)): ?>
        <div class="empty">
            <p>Aún no has reservado ningún alojamiento.</p>
            <a href="index.php" style="color:#0077b6; margin-top:1rem; display:inline-block; font-weight:600;">Explorar alojamientos</a>
        </div>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($alojamientos as $a): 
                $ruta = "img/ejemplos/" . htmlspecialchars($a['imagen']);
                $src = file_exists($ruta) ? $ruta : 'img/ejemplos/placeholder.jpg';
            ?>
                <div class="card">
                    <img src="<?= $src ?>" alt="<?= htmlspecialchars($a['nombre']) ?>">
                    <div class="card-info">
                        <h3><?= htmlspecialchars($a['nombre']) ?></h3>
                        <p class="price">$<?= number_format($a['precio'], 2) ?> / noche</p>
                        <form method="POST" action="cancelar_reserva.php">
                            <input type="hidden" name="alojamiento_id" value="<?= $a['id'] ?>">
                            <button type="submit" class="cancel-btn" onclick="return confirm('¿Cancelar esta reserva?')">Cancelar</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

</body>
</html>
