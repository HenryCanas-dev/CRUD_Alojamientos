php<?php
require 'functions.php';
$alojamientos = getAlojamientos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alojamientos Disponibles</title>
    <link rel="stylesheet" href="css/styles.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* === ESTILOS GLOBALES === */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: #333;
            line-height: 1.6;
        }

        /* === HEADER === */
        header {
            background: #0077b6;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        header h1 { font-size: 1.5rem; font-weight: 600; }
        nav a {
            color: white;
            text-decoration: none;
            margin-left: 1.2rem;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: 0.3s;
        }
        nav a:hover { background: rgba(255,255,255,0.2); }

        /* === MAIN === */
        main {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        /* === GRID DE ALOJAMIENTOS === */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 1.5rem;
            margin-top: 1rem;
        }

        .card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: 1px solid #eee;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }

        /* IMÁGENES CONTROLADAS */
        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-bottom: 1px solid #eee;
        }

        .card-info {
            padding: 1rem;
        }

        .card-info h2 {
            font-size: 1.15rem;
            color: #023e8a;
            margin-bottom: 0.4rem;
            font-weight: 600;
        }

        .card-info .desc {
            font-size: 0.9rem;
            color: #555;
            margin-bottom: 0.7rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-info .price {
            font-size: 1.2rem;
            font-weight: 700;
            color: #0077b6;
        }

        /* === MENSAJE VACÍO === */
        .empty {
            text-align: center;
            padding: 3rem;
            color: #888;
            font-size: 1.1rem;
        }

        /* === RESPONSIVE === */
        @media (max-width: 768px) {
            header { flex-direction: column; text-align: center; gap: 1rem; }
            .grid { grid-template-columns: 1fr; }
            main { padding: 0 0.5rem; }
        }
    </style>
</head>
<body>

<header>
    <h1>Alojamientos</h1>
    <nav>
        <a href="login.php">Iniciar sesión</a>
        <a href="register.php">Registrarse</a>
    </nav>
</header>

<main>
    <?php if (empty($alojamientos)): ?>
        <p class="empty">No hay alojamientos disponibles en este momento.</p>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($alojamientos as $a): 
                $ruta = "img/ejemplos/" . htmlspecialchars($a['imagen']);
                $src = file_exists($ruta) ? $ruta : 'img/ejemplos/placeholder.jpg';
            ?>
                <div class="card">
                    <img src="<?= $src ?>" alt="<?= htmlspecialchars($a['nombre']) ?>">
                    <div class="card-info">
                        <h2><?= htmlspecialchars($a['nombre']) ?></h2>
                        <p class="desc"><?= htmlspecialchars($a['descripcion']) ?></p>
                        <p class="price">$<?= number_format($a['precio'], 2) ?> / noche</p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

</body>
</html>
