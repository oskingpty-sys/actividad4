<?php
// ─────────────────────────────────────────────
//  listado.php  –  READ (ver todos los registros)
// ─────────────────────────────────────────────
require "conexion.php";

$mensaje = "";

// ── Búsqueda ──────────────────────────────────
$buscar = $conn->real_escape_string(trim($_GET["buscar"] ?? ""));
$where  = $buscar
    ? "WHERE nombre LIKE '%$buscar%' OR apellido LIKE '%$buscar%' OR email LIKE '%$buscar%'"
    : "";

$resultado = $conn->query("SELECT * FROM encuestas $where ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registros – UTCBT</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            background: #f4f4f4;
            color: #000;
            padding: 20px;
        }

        h2 {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .nav {
            text-align: center;
            margin-bottom: 12px;
        }

        .nav a {
            display: inline-block;
            padding: 5px 14px;
            background: #3a7bd5;
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            border-radius: 3px;
            margin: 0 4px;
        }

        .nav a:hover { background: #2860b0; }

        .buscador {
            text-align: center;
            margin-bottom: 12px;
        }

        .buscador input[type="text"] {
            padding: 4px 8px;
            font-size: 13px;
            border: 1px solid #aaa;
            width: 260px;
        }

        .buscador button {
            padding: 4px 12px;
            font-size: 13px;
            background: #3a7bd5;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        .buscador a.limpiar {
            font-size: 12px;
            color: #666;
            margin-left: 8px;
            text-decoration: none;
        }

        .buscador a.limpiar:hover { text-decoration: underline; }

        .contador {
            text-align: center;
            font-size: 12px;
            color: #555;
            margin-bottom: 8px;
        }

        .tabla-wrap {
            overflow-x: auto;
        }

        table.lista {
            border-collapse: collapse;
            width: 100%;
            max-width: 960px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #ccc;
        }

        table.lista th {
            background: #3a7bd5;
            color: #fff;
            padding: 7px 10px;
            text-align: left;
            font-size: 13px;
            border: 1px solid #2860b0;
        }

        table.lista td {
            border: 1px solid #ddd;
            padding: 6px 10px;
            font-size: 13px;
            vertical-align: top;
        }

        table.lista tr:nth-child(even) td { background: #f9f9f9; }
        table.lista tr:hover td { background: #eef4ff; }

        .acciones a {
            display: inline-block;
            padding: 3px 10px;
            font-size: 12px;
            border-radius: 3px;
            text-decoration: none;
            margin-right: 4px;
        }

        .btn-editar {
            background: #ffc107;
            color: #000;
            border: 1px solid #e0a800;
        }

        .btn-editar:hover { background: #e0a800; }

        .btn-eliminar {
            background: #dc3545;
            color: #fff;
            border: 1px solid #b02a37;
        }

        .btn-eliminar:hover { background: #b02a37; }

        .sin-registros {
            text-align: center;
            color: #888;
            padding: 20px;
            font-style: italic;
        }

        .exito { color: green; text-align: center; font-weight: bold; margin-bottom: 8px; }
        .error { color: red;   text-align: center; font-weight: bold; margin-bottom: 8px; }
    </style>
</head>
<body>

<h2>Encuesta estudiantil Universidad Tecnológica Centro de Bocas del Toro</h2>

<div class="nav">
    <a href="encuesta.php">➕ Nueva encuesta</a>
    <a href="listado.php">📋 Ver registros</a>
</div>

<?php
if (isset($_GET["eliminado"])): ?>
    <p class="exito">🗑 Registro de <?= htmlspecialchars(urldecode($_GET["nombre"] ?? "")) ?> eliminado correctamente.</p>
<?php elseif (isset($_GET["error"])): ?>
    <p class="error">✘ No se encontró el registro a eliminar.</p>
<?php endif; ?>

<!-- Búsqueda -->
<form method="GET" action="listado.php" class="buscador">
    <input type="text" name="buscar"
           placeholder="Buscar por nombre, apellido o email..."
           value="<?= htmlspecialchars($buscar) ?>">
    <button type="submit">🔍 Buscar</button>
    <?php if ($buscar): ?>
        <a href="listado.php" class="limpiar">✖ Limpiar</a>
    <?php endif; ?>
</form>

<p class="contador">
    <?= $resultado->num_rows ?> registro(s) encontrado(s)
    <?= $buscar ? " para <strong>" . htmlspecialchars($buscar) . "</strong>" : "" ?>
</p>

<div class="tabla-wrap">
<table class="lista">
    <thead>
        <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Email</th>
            <th>Lenguajes</th>
            <th>Facultad</th>
            <th>Sexo</th>
            <th>Observación</th>
            <th>Fecha</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php if ($resultado->num_rows > 0):
        while ($fila = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= $fila["id"] ?></td>
            <td><?= htmlspecialchars($fila["nombre"]) ?></td>
            <td><?= htmlspecialchars($fila["apellido"]) ?></td>
            <td><?= htmlspecialchars($fila["email"]) ?></td>
            <td><?= htmlspecialchars($fila["lenguajes"]) ?></td>
            <td><?= htmlspecialchars($fila["facultad"]) ?></td>
            <td><?= htmlspecialchars($fila["sexo"]) ?></td>
            <td><?= nl2br(htmlspecialchars($fila["observacion"])) ?></td>
            <td><?= date("d/m/Y", strtotime($fila["fecha"])) ?></td>
            <td class="acciones">
                <a href="encuesta.php?editar=<?= $fila["id"] ?>" class="btn-editar">✏️ Editar</a>
                <a href="eliminar.php?id=<?= $fila["id"] ?>" class="btn-eliminar"
                   onclick="return confirm('¿Eliminar el registro de <?= htmlspecialchars($fila["nombre"]." ".$fila["apellido"]) ?>?')">
                   🗑 Eliminar
                </a>
            </td>
        </tr>
        <?php endwhile;
    else: ?>
        <tr><td colspan="10" class="sin-registros">No hay registros para mostrar.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>

</body>
</html>