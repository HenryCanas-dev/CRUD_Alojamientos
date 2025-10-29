-- 1️⃣ Crear la base de datos
CREATE DATABASE IF NOT EXISTS alojamientos_db;
USE alojamientos_db;

-- 2️⃣ Crear tabla de usuarios
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user'
);

-- 3️⃣ Crear tabla de alojamientos
CREATE TABLE IF NOT EXISTS alojamientos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2),
    imagen VARCHAR(100)
);

-- 4️⃣ Tabla intermedia para alojamientos de usuarios
CREATE TABLE IF NOT EXISTS user_alojamientos (
    user_id INT,
    alojamiento_id INT,
    PRIMARY KEY(user_id, alojamiento_id),
    FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY(alojamiento_id) REFERENCES alojamientos(id) ON DELETE CASCADE
);

-- 5️⃣ Crear usuario admin
INSERT INTO users (username, email, password, role) VALUES
('Admin', 'admin@example.com', '$2y$10$D9kZyN8pC7Z2L8K2FgQJheAZR7mO6v82Z/8mUQJ/I2YIkP5QsXsdG', 'admin');
-- password: admin123

-- 6️⃣ Precargar algunos alojamientos
INSERT INTO alojamientos (nombre, descripcion, precio, imagen) VALUES
('Hotel Sol', 'Cómodo hotel con piscina', 50.00, 'img1.jpg'),
('Hostal Luna', 'Alojamiento económico cerca del centro', 25.00, 'img2.jpg'),
('Cabañas Verde', 'Cabañas en zona natural', 40.00, 'img3.jpg');
