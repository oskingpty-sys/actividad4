<?php
// ─────────────────────────────────────────────
//  eliminar.php  –  DELETE
// ─────────────────────────────────────────────
require "conexion.php";

if (isset($_GET["id"])) {
    $id = (int)$_GET["id"];

    // Verificar que exista
    $check = $conn->query("SELECT id, nombre, apellido FROM encuestas WHERE id = $id");

    if ($check && $check->num_rows === 1) {
        $fila = $check->fetch_assoc();
        $conn->query("DELETE FROM encuestas WHERE id = $id");
        // Redirigir al listado con mensaje en la URL
        header("Location: listado.php?eliminado=1&nombre=" . urlencode($fila["nombre"] . " " . $fila["apellido"]));
        exit;
    } else {
        header("Location: listado.php?error=no_encontrado");
        exit;
    }
} else {
    header("Location: listado.php");
    exit;
}