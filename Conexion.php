<?php
// ─────────────────────────────────────────────
//  conexion.php  –  Configuración de base de datos
// ─────────────────────────────────────────────
$host     = "localhost";
$usuario  = "root";   // Cambia si tu usuario MySQL es diferente
$password = "";       // Cambia si tienes contraseña en MySQL

// 1. Conectar SIN especificar base de datos primero
$conn = new mysqli($host, $usuario, $password);

if ($conn->connect_error) {
    die("<p style='color:red;text-align:center'>❌ Error de conexión: " . $conn->connect_error . "<br>Verifica que XAMPP esté corriendo y MySQL esté iniciado.</p>");
}

// 2. Crear la base de datos si no existe
$conn->query("CREATE DATABASE IF NOT EXISTS encuesta_utcbt CHARACTER SET utf8 COLLATE utf8_general_ci");

// 3. Seleccionar la base de datos
$conn->select_db("encuesta_utcbt");

// 4. Crear la tabla si no existe
$conn->query("
    CREATE TABLE IF NOT EXISTS encuestas (
        id          INT AUTO_INCREMENT PRIMARY KEY,
        nombre      VARCHAR(100)  NOT NULL,
        apellido    VARCHAR(100)  NOT NULL,
        email       VARCHAR(150)  NOT NULL,
        lenguajes   VARCHAR(255)  NOT NULL DEFAULT '',
        facultad    VARCHAR(100)  NOT NULL,
        sexo        VARCHAR(20)   NOT NULL,
        observacion TEXT,
        fecha       TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
    )
");

$conn->set_charset("utf8");