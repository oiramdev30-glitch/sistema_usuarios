-- ============================================================
-- SISTEMA DE GESTIÓN DE USUARIOS
-- Base de datos: gestion_usuarios
-- ============================================================
CREATE DATABASE IF NOT EXISTS gestion_usuarios
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE gestion_usuarios;

-- ============================================================
-- ESTRUCTURA DE LA TABLA usuarios
-- ============================================================
-- id          : Identificador único (autoincremental)
-- nombre      : Nombre completo del usuario
-- correo      : Correo electrónico (debe ser único)
-- password    : Hash de la contraseña (NUNCA en texto plano)
-- rol         : admin | usuario (controla los permisos)
-- fecha_creacion : Fecha de registro (automática)
-- ============================================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'usuario') NOT NULL DEFAULT 'usuario',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- DATOS DE PRUEBA
-- Contraseñas ya cifradas con password_hash()
-- Admin:   admin@admin.com / 123456
-- Usuario: usuario@demo.com / 123456
-- ============================================================
INSERT INTO usuarios (nombre, correo, password, rol) VALUES
('Administrador', 'admin@admin.com', '$2y$10$Frp8hFGGvlzJsca7sJ.bQOce2.Ly585EVSQjESjiw5U7skzgXhz3u', 'admin');

INSERT INTO usuarios (nombre, correo, password, rol) VALUES
('Usuario de Prueba', 'usuario@demo.com', '$2y$10$Frp8hFGGvlzJsca7sJ.bQOce2.Ly585EVSQjESjiw5U7skzgXhz3u', 'usuario');