<?php
require_once 'db.php';

// === ALOJAMIENTOS ===
function getAlojamientos() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM alojamientos ORDER BY id DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAlojamiento($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM alojamientos WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Agrega un alojamiento
 * @param string $nombre
 * @param string $descripcion
 * @param float $precio
 * @param string $imagen → solo el nombre del archivo: img1.jpg
 */
function agregarAlojamiento($nombre, $descripcion, $precio, $imagen) {
    global $pdo;

    // Validación básica (opcional, ya lo haces en admin.php)
    if (empty($nombre) || empty($descripcion) || $precio <= 0 || empty($imagen)) {
        return false;
    }

    // Sanitizar nombre de archivo (solo por seguridad)
    $imagen = basename($imagen); // Evita ../ o rutas maliciosas
    if (!preg_match('/^img\d+\.jpg$/i', $imagen)) {
        return false; // Solo permite img1.jpg, img2.jpg, etc.
    }

    $stmt = $pdo->prepare("INSERT INTO alojamientos (nombre, descripcion, precio, imagen) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$nombre, $descripcion, $precio, $imagen]);
}

// === RESERVAS DE USUARIO ===
function agregarAlojamientoUsuario($user_id, $alojamiento_id) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT IGNORE INTO user_alojamientos (user_id, alojamiento_id) VALUES (?, ?)");
    return $stmt->execute([$user_id, $alojamiento_id]);
}

function eliminarAlojamientoUsuario($user_id, $alojamiento_id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM user_alojamientos WHERE user_id = ? AND alojamiento_id = ?");
    return $stmt->execute([$user_id, $alojamiento_id]);
}

function getAlojamientosUsuario($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT a.* FROM alojamientos a 
        JOIN user_alojamientos ua ON a.id = ua.alojamiento_id 
        WHERE ua.user_id = ?
        ORDER BY a.id DESC
    ");
    $stmt->execute([$user_id]);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // SIEMPRE devolver array (vacío si no hay resultados)
    return $result ?: [];
}

// === USUARIOS ===
function buscarUsuarioPorEmail($email) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function crearUsuario($username, $email, $password) {
    global $pdo;
    if (buscarUsuarioPorEmail($email)) {
        return false; // Ya existe
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')");
    return $stmt->execute([$username, $email, $hash]);
}

function getUserById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id, username, email, role FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
