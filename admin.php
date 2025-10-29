<?php
session_start();
if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require 'functions.php';
require 'db.php';

// === IMÁGENES DISPONIBLES ===
$directorio = 'img/ejemplos/';
$imagenes_disponibles = [];
if (is_dir($directorio)) {
    $archivos = scandir($directorio);
    foreach ($archivos as $archivo) {
        if (preg_match('/^img\d+\.jpg$/i', $archivo)) {
            $imagenes_disponibles[] = $archivo;
        }
    }
    sort($imagenes_disponibles);
}

// === PROCESAR FORMULARIO ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['nombre'], $_POST['descripcion'], $_POST['precio'], $_POST['imagen'])) {
        $nombre = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);
        $precio = floatval($_POST['precio']);
        $imagen = basename($_POST['imagen']);

        if (!empty($nombre) && !empty($descripcion) && $precio > 0 && in_array($imagen, $imagenes_disponibles)) {
            agregarAlojamiento($nombre, $descripcion, $precio, $imagen);
        }
    }

    if (isset($_POST['eliminar_id'])) {
        $id = intval($_POST['eliminar_id']);
        $stmt = $pdo->prepare("DELETE FROM alojamientos WHERE id = ?");
        $stmt->execute([$id]);
    }
}

$alojamientos = getAlojamientos();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Hoteles</title>
    <link rel="stylesheet" href="css/styles.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        /* Compacto y elegante */
        main { max-width: 1100px; margin: 1.5rem auto; padding: 0 1rem; }
        header { padding: 0.8rem 1.5rem; font-size: 1.1rem; }
        header h1 { font-size: 1.3rem; }

        /* FORMULARIO COMPACTO */
        .admin-form {
            background: white;
            border-radius: 14px;
            padding: 1.3rem;
            box-shadow: 0 6px 20px rgba(0,0,0,0.07);
            margin-bottom: 1.8rem;
        }
        .admin-form h2 { font-size: 1.4rem; margin-bottom: 0.4rem; color: #023e8a; }
        .form-desc { font-size: 0.88rem; color: #666; margin-bottom: 1rem; }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.9rem;
        }
        .form-field { display: flex; flex-direction: column; }
        .form-field label { font-size: 0.9rem; font-weight: 600; color: #023e8a; margin-bottom: 0.3rem; }
        .form-field input, .form-field select, .form-field textarea {
            padding: 0.65rem;
            border: 1.4px solid #ddd;
            border-radius: 8px;
            font-size: 0.95rem;
            background: #fdfdfd;
        }
        .form-field textarea { min-height: 80px; resize: vertical; }
        .form-field select { cursor: pointer; }

        .form-buttons {
            grid-column: 1 / -1;
            text-align: center;
            margin-top: 0.5rem;
        }
        .form-buttons button {
            background: #0077b6;
            color: white;
            padding: 0.7rem 1.8rem;
            font-size: 0.95rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }
        .form-buttons button:hover { background: #0096c7; transform: translateY(-1px); }

        /* GRID DE HOTELES MÁS CORTO */
        .admin-list h2 { font-size: 1.4rem; margin-bottom: 1rem; color: #023e8a; }
        .hotel-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 1rem;
        }
        .hotel-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            transition: 0.3s;
            border: 1px solid #f0f0f0;
        }
        .hotel-card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,0.14); }

        .hotel-card img {
            width: 100%;
            height: 140px; /* Más corto */
            object-fit: cover;
        }
        .hotel-info { padding: 0.9rem; }
        .hotel-info h3 { font-size: 1.05rem; margin-bottom: 0.3rem; color: #023e8a; }
        .hotel-info .price { font-size: 1.1rem; font-weight: 700; color: #0077b6; margin-bottom: 0.4rem; }
        .hotel-info .desc {
            font-size: 0.84rem;
            color: #555;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 0.6rem;
        }
        .delete-btn {
            width: 100%;
            padding: 0.55rem;
            background: #e63946;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        .delete-btn:hover { background: #c1121f; }

        /* Responsive */
        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .hotel-grid { grid-template-columns: 1fr; }
        }

        /* Vista previa pequeña */
        #preview {
            width: 100%;
            height: 70px;
            object-fit: cover;
            border-radius: 6px;
            margin-top: 0.4rem;
            border: 1px solid #eee;
            display: none;
        }
    </style>
</head>
<body>

<header>
    <h1>Admin - <?= htmlspecialchars($_SESSION['username']) ?></h1>
    <div class="actions"><a href="logout.php">Salir</a></div>
</header>

<main>

    <!-- FORMULARIO COMPACTO -->
    <section class="admin-form">
        <h2>Agregar Hotel</h2>
        <p class="form-desc">Selecciona una imagen de <code>img/ejemplos/</code></p>

        <form method="POST" class="form-grid" id="hotelForm">
            <div class="form-field">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" required placeholder="Hotel Sol">
            </div>

            <div class="form-field">
                <label for="precio">Precio ($)</label>
                <input type="number" id="precio" name="precio" step="0.01" required placeholder="89.99">
            </div>

            <div class="form-field">
                <label for="imagen">Imagen</label>
                <select id="imagen" name="imagen" required onchange="previewImage()">
                    <option value="">-- Elige --</option>
                    <?php foreach ($imagenes_disponibles as $img): ?>
                        <option value="<?= htmlspecialchars($img) ?>"><?= $img ?></option>
                    <?php endforeach; ?>
                </select>
                <img id="preview" src="" alt="Vista previa">
            </div>

            <div class="form-field" style="grid-column: 1 / -1;">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" required placeholder="Hotel con vista al mar..."></textarea>
            </div>

            <div class="form-buttons">
                <button type="submit">Agregar</button>
            </div>
        </form>
    </section>

    <!-- GRID DE HOTELES CORTO -->
    <section class="admin-list">
        <h2>Hoteles Registrados (<?= count($alojamientos) ?>)</h2>
        <?php if (empty($alojamientos)): ?>
            <p style="text-align:center; color:#888; font-size:0.95rem;">Aún no hay hoteles.</p>
        <?php else: ?>
            <div class="hotel-grid">
                <?php foreach ($alojamientos as $hotel): 
                    $ruta = $directorio . $hotel['imagen'];
                    $src = file_exists($ruta) ? $ruta : 'img/ejemplos/placeholder.jpg';
                ?>
                    <div class="hotel-card">
                        <img src="<?= $src ?>" alt="<?= htmlspecialchars($hotel['nombre']) ?>">
                        <div class="hotel-info">
                            <h3><?= htmlspecialchars($hotel['nombre']) ?></h3>
                            <div class="price">$<?= number_format($hotel['precio'], 2) ?></div>
                            <p class="desc"><?= htmlspecialchars($hotel['descripcion']) ?></p>
                            <form method="POST" onsubmit="return confirm('¿Eliminar?');">
                                <input type="hidden" name="eliminar_id" value="<?= $hotel['id'] ?>">
                                <button type="submit" class="delete-btn">Eliminar</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

</main>

<script>
function previewImage() {
    const select = document.getElementById('imagen');
    const preview = document.getElementById('preview');
    if (select.value) {
        preview.src = 'img/ejemplos/' + select.value;
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
}
</script>

</body>
</html>