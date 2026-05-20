<?php
// ─────────────────────────────────────────────
//  encuesta.php  –  CREATE y UPDATE (UI rediseñada)
// ─────────────────────────────────────────────
require "conexion.php";

$mensaje   = "";
$tipoMsg   = "";
$editando  = false;
$registro  = ["id"=>"","nombre"=>"","apellido"=>"","email"=>"",
               "lenguajes"=>"","facultad"=>"Ingeniería en Sistemas",
               "sexo"=>"","observacion"=>""];

$facultades   = ["Ingeniería en Sistemas","Administración de Empresas","Contabilidad","Turismo","Enfermería"];
$lenguajesOpc = ["Java","PHP","C#","Python"];

if (isset($_GET["editar"])) {
    $id  = (int)$_GET["editar"];
    $res = $conn->query("SELECT * FROM encuestas WHERE id = $id");
    if ($res && $res->num_rows === 1) {
        $registro = $res->fetch_assoc();
        $editando = true;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["enviar"])) {
    $id          = (int)($_POST["id"] ?? 0);
    $nombre      = $conn->real_escape_string(trim($_POST["nombre"] ?? ""));
    $apellido    = $conn->real_escape_string(trim($_POST["apellido"] ?? ""));
    $email       = $conn->real_escape_string(trim($_POST["email"] ?? ""));
    $lenguajes   = $conn->real_escape_string(implode(", ", $_POST["lenguajes"] ?? []));
    $facultad    = $conn->real_escape_string($_POST["facultad"] ?? "");
    $sexo        = $conn->real_escape_string($_POST["sexo"] ?? "");
    $observacion = $conn->real_escape_string(trim($_POST["observacion"] ?? ""));

    if ($nombre && $apellido && $email) {
        if ($id > 0) {
            $conn->query("UPDATE encuestas SET nombre='$nombre',apellido='$apellido',email='$email',
                          lenguajes='$lenguajes',facultad='$facultad',sexo='$sexo',observacion='$observacion'
                          WHERE id=$id");
            $mensaje = "Registro actualizado correctamente.";
        } else {
            $conn->query("INSERT INTO encuestas (nombre,apellido,email,lenguajes,facultad,sexo,observacion)
                          VALUES ('$nombre','$apellido','$email','$lenguajes','$facultad','$sexo','$observacion')");
            $mensaje = "¡Gracias $nombre! Tu encuesta fue enviada.";
        }
        $tipoMsg  = "exito";
        $registro = ["id"=>"","nombre"=>"","apellido"=>"","email"=>"",
                     "lenguajes"=>"","facultad"=>"Ingeniería en Sistemas","sexo"=>"","observacion"=>""];
        $editando = false;
    } else {
        $mensaje  = "Completa los campos obligatorios: Nombre, Apellido y Email.";
        $tipoMsg  = "error";
        $registro = compact("nombre","apellido","email","lenguajes","facultad","sexo","observacion");
        $registro["id"] = $id;
        $editando = ($id > 0);
    }
}

$lengsSeleccionados = array_map("trim", explode(",", $registro["lenguajes"] ?? ""));
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Encuesta Estudiantil · UTCBT</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
<style>
  :root {
    --bg:        #080c14;
    --surface:   rgba(255,255,255,0.04);
    --border:    rgba(0,229,255,0.18);
    --cyan:      #00e5ff;
    --cyan-dim:  rgba(0,229,255,0.10);
    --cyan-glow: rgba(0,229,255,0.35);
    --text:      #e8edf5;
    --muted:     rgba(232,237,245,0.45);
    --error:     #ff4f6a;
    --success:   #00e5a0;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    min-height: 100vh;
    background: var(--bg);
    font-family: 'DM Sans', sans-serif;
    color: var(--text);
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 40px 16px 60px;
    position: relative;
    overflow-x: hidden;
  }

  /* Orbs */
  .orb {
    position: fixed;
    border-radius: 50%;
    filter: blur(90px);
    pointer-events: none;
    z-index: 0;
  }
  .orb-1 {
    width: 540px; height: 540px;
    background: radial-gradient(circle, rgba(0,229,255,0.13), transparent 70%);
    top: -140px; left: -180px;
    animation: drift1 13s ease-in-out infinite alternate;
  }
  .orb-2 {
    width: 440px; height: 440px;
    background: radial-gradient(circle, rgba(99,40,255,0.16), transparent 70%);
    bottom: -110px; right: -130px;
    animation: drift2 15s ease-in-out infinite alternate;
  }
  .orb-3 {
    width: 300px; height: 300px;
    background: radial-gradient(circle, rgba(0,229,160,0.08), transparent 70%);
    top: 50%; right: -80px;
    animation: drift1 18s ease-in-out infinite alternate-reverse;
  }
  @keyframes drift1 { to { transform: translate(60px, 40px); } }
  @keyframes drift2 { to { transform: translate(-50px, -30px); } }

  .wrapper { position: relative; z-index: 1; width: 100%; max-width: 640px; }

  /* Header */
  header {
    text-align: center;
    margin-bottom: 30px;
    animation: fadeDown .65s ease both;
  }
  .badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-family: 'DM Sans', sans-serif;
    font-size: 11px;
    letter-spacing: .15em;
    text-transform: uppercase;
    color: var(--cyan);
    border: 1px solid var(--border);
    background: var(--cyan-dim);
    padding: 5px 14px;
    border-radius: 99px;
    margin-bottom: 16px;
  }
  .badge-dot { width: 6px; height: 6px; background: var(--cyan); border-radius: 50%; animation: pulse 2s infinite; }
  @keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.4;transform:scale(.8)} }

  h1 {
    font-family: 'Syne', sans-serif;
    font-size: clamp(1.6rem, 4vw, 2.1rem);
    font-weight: 800;
    line-height: 1.15;
    background: linear-gradient(135deg, #fff 30%, var(--cyan) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }
  .subtitle {
    margin-top: 8px;
    font-size: 13.5px;
    color: var(--muted);
    font-weight: 300;
    font-style: italic;
  }

  /* Nav */
  .nav {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 22px;
    animation: fadeDown .65s .08s ease both;
  }
  .nav a {
    font-size: 13px;
    font-weight: 500;
    padding: 7px 20px;
    border-radius: 99px;
    text-decoration: none;
    transition: all .22s;
    border: 1px solid rgba(255,255,255,0.1);
    color: var(--muted);
    background: rgba(255,255,255,0.03);
    letter-spacing: .02em;
  }
  .nav a.active, .nav a:hover {
    background: var(--cyan-dim);
    color: var(--cyan);
    border-color: var(--cyan);
    box-shadow: 0 0 18px var(--cyan-glow);
  }

  /* Card */
  .card {
    background: rgba(255,255,255,0.028);
    border: 1px solid rgba(255,255,255,0.09);
    border-top-color: rgba(0,229,255,0.2);
    border-radius: 22px;
    padding: 38px 42px;
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);
    box-shadow:
      0 8px 48px rgba(0,0,0,0.45),
      inset 0 1px 0 rgba(255,255,255,0.07),
      0 0 0 1px rgba(0,229,255,0.04);
    animation: fadeUp .65s .14s ease both;
  }

  /* Edit banner */
  .edit-banner {
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(255,193,7,0.07);
    border: 1px solid rgba(255,193,7,0.25);
    border-radius: 12px;
    padding: 11px 16px;
    margin-bottom: 22px;
    font-size: 13px;
    color: #ffd54f;
  }
  .edit-banner a {
    margin-left: auto;
    color: rgba(255,213,79,.6);
    font-size: 12px;
    text-decoration: none;
    transition: color .2s;
  }
  .edit-banner a:hover { color: #ffd54f; }

  /* Alert */
  .alert {
    border-radius: 12px;
    padding: 13px 16px;
    font-size: 13.5px;
    margin-bottom: 22px;
    display: flex;
    align-items: center;
    gap: 10px;
    animation: slideIn .35s ease both;
  }
  .alert.exito { background: rgba(0,229,160,0.09); border: 1px solid rgba(0,229,160,0.28); color: var(--success); }
  .alert.error { background: rgba(255,79,106,0.09); border: 1px solid rgba(255,79,106,0.28); color: var(--error); }
  .alert-icon { font-size: 16px; flex-shrink: 0; }

  /* Form */
  .form-grid { display: flex; flex-direction: column; gap: 22px; }
  .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  .field { display: flex; flex-direction: column; gap: 8px; }

  .field-label {
    font-size: 11.5px;
    font-weight: 600;
    letter-spacing: .09em;
    text-transform: uppercase;
    color: rgba(232,237,245,0.5);
    font-family: 'Syne', sans-serif;
  }

  input[type="text"],
  input[type="email"],
  select,
  textarea {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.09);
    border-radius: 11px;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    padding: 12px 15px;
    outline: none;
    transition: border-color .2s, box-shadow .2s, background .2s;
    width: 100%;
    -webkit-appearance: none;
  }
  input::placeholder, textarea::placeholder { color: rgba(232,237,245,0.22); }
  input:focus, select:focus, textarea:focus {
    border-color: var(--cyan);
    background: rgba(0,229,255,0.05);
    box-shadow: 0 0 0 3px rgba(0,229,255,0.11);
  }

  select {
    cursor: pointer;
    background-image: url("data:image/svg+xml,%3Csvg width='11' height='7' viewBox='0 0 11 7' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1l4.5 5L10 1' stroke='%2300e5ff' stroke-width='1.6' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    padding-right: 38px;
  }
  select option { background: #111827; }

  textarea { resize: vertical; min-height: 112px; }

  /* Checkboxes */
  .check-group { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
  .check-item {
    display: flex; align-items: center; gap: 11px;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 11px;
    padding: 11px 15px;
    cursor: pointer;
    transition: all .2s;
    user-select: none;
  }
  .check-item:hover { border-color: var(--cyan); background: var(--cyan-dim); }
  .check-item input[type="checkbox"] { display: none; }
  .check-box {
    width: 19px; height: 19px;
    border: 1.5px solid rgba(255,255,255,0.18);
    border-radius: 6px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    transition: all .2s;
  }
  .check-item input:checked + .check-box {
    background: var(--cyan);
    border-color: var(--cyan);
    box-shadow: 0 0 12px rgba(0,229,255,0.5);
  }
  .check-item input:checked + .check-box::after {
    content: '';
    width: 5px; height: 9px;
    border: 2px solid #000;
    border-top: none; border-left: none;
    transform: rotate(45deg) translateY(-1px);
    display: block;
  }
  .check-label { font-size: 13.5px; font-weight: 500; transition: color .2s; }
  .check-item input:checked ~ .check-label { color: var(--cyan); }

  /* Radio */
  .radio-group { display: flex; gap: 12px; }
  .radio-item {
    display: flex; align-items: center; gap: 10px; justify-content: center;
    flex: 1;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 11px;
    padding: 12px 20px;
    cursor: pointer;
    transition: all .2s;
    user-select: none;
  }
  .radio-item:hover { border-color: var(--cyan); background: var(--cyan-dim); }
  .radio-item input[type="radio"] { display: none; }
  .radio-dot {
    width: 18px; height: 18px;
    border: 1.5px solid rgba(255,255,255,0.22);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    transition: all .2s;
  }
  .radio-item input:checked + .radio-dot {
    border-color: var(--cyan);
    box-shadow: 0 0 10px var(--cyan-glow);
  }
  .radio-item input:checked + .radio-dot::after {
    content: ''; width: 8px; height: 8px;
    background: var(--cyan); border-radius: 50%;
  }
  .radio-label { font-size: 13.5px; font-weight: 500; transition: color .2s; }
  .radio-item input:checked ~ .radio-label { color: var(--cyan); }

  /* Divider */
  .divider {
    height: 1px;
    background: linear-gradient(to right, transparent, rgba(0,229,255,0.12), transparent);
  }

  /* Buttons */
  .btn-row { display: flex; gap: 12px; margin-top: 6px; }
  .btn {
    flex: 1;
    font-family: 'Syne', sans-serif;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: .03em;
    padding: 14px 24px;
    border-radius: 13px;
    border: none;
    cursor: pointer;
    transition: all .22s;
    text-decoration: none;
    display: flex; align-items: center; justify-content: center; gap: 8px;
  }
  .btn-primary {
    background: var(--cyan);
    color: #000;
    box-shadow: 0 0 28px rgba(0,229,255,0.38);
  }
  .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 32px rgba(0,229,255,0.55);
    background: #33ecff;
  }
  .btn-primary:active { transform: translateY(0); }
  .btn-ghost {
    background: rgba(255,255,255,0.05);
    color: var(--muted);
    border: 1px solid rgba(255,255,255,0.09);
    flex: 0 0 auto;
    padding-left: 20px; padding-right: 20px;
  }
  .btn-ghost:hover { background: rgba(255,255,255,0.09); color: var(--text); }

  /* Animations */
  @keyframes fadeDown {
    from { opacity: 0; transform: translateY(-18px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  @keyframes slideIn {
    from { opacity: 0; transform: translateX(-8px); }
    to   { opacity: 1; transform: translateX(0); }
  }

  footer {
    margin-top: 26px;
    font-size: 12px;
    color: rgba(232,237,245,0.18);
    text-align: center;
    animation: fadeUp .65s .25s ease both;
  }

  @media (max-width: 520px) {
    .card { padding: 22px 16px; }
    .row-2 { grid-template-columns: 1fr; }
    .radio-group { flex-direction: column; }
  }
</style>
</head>
<body>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>

<div class="wrapper">

  <header>
    <div class="badge">
      <span class="badge-dot"></span>
      Universidad Tecnológica · Bocas del Toro
    </div>
    <h1>Encuesta Estudiantil</h1>
    <p class="subtitle">Comparte tus preferencias académicas con nosotros</p>
  </header>

  <nav class="nav">
    <a href="encuesta.php" class="active">✦ Nueva Encuesta</a>
    <a href="listado.php">☰ Ver Registros</a>
  </nav>

  <div class="card">

    <?php if ($editando): ?>
    <div class="edit-banner">
      <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#ffd54f" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
      Modo edición — Registro #<?= $registro["id"] ?>
      <a href="encuesta.php">✕ Cancelar</a>
    </div>
    <?php endif; ?>

    <?php if ($mensaje): ?>
    <div class="alert <?= $tipoMsg ?>">
      <span class="alert-icon"><?= $tipoMsg === 'exito' ? '✓' : '⚠' ?></span>
      <?= htmlspecialchars($mensaje) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="encuesta.php">
      <input type="hidden" name="id" value="<?= htmlspecialchars($registro["id"]) ?>">
      <div class="form-grid">

        <div class="row-2">
          <div class="field">
            <span class="field-label">Nombre</span>
            <input type="text" name="nombre" placeholder="Tu nombre"
                   value="<?= htmlspecialchars($registro["nombre"]) ?>">
          </div>
          <div class="field">
            <span class="field-label">Apellido</span>
            <input type="text" name="apellido" placeholder="Tu apellido"
                   value="<?= htmlspecialchars($registro["apellido"]) ?>">
          </div>
        </div>

        <div class="field">
          <span class="field-label">Correo Electrónico</span>
          <input type="email" name="email" placeholder="correo@ejemplo.com"
                 value="<?= htmlspecialchars($registro["email"]) ?>">
        </div>

        <div class="divider"></div>

        <div class="field">
          <span class="field-label">Lenguajes que más te gustan</span>
          <div class="check-group">
            <?php foreach ($lenguajesOpc as $op):
              $ch = in_array($op, $lengsSeleccionados) ? "checked" : ""; ?>
            <label class="check-item">
              <input type="checkbox" name="lenguajes[]" value="<?= $op ?>" <?= $ch ?>>
              <span class="check-box"></span>
              <span class="check-label"><?= $op ?></span>
            </label>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="field">
          <span class="field-label">Facultad</span>
          <select name="facultad">
            <?php foreach ($facultades as $f):
              $sel = ($registro["facultad"] === $f) ? "selected" : ""; ?>
            <option value="<?= $f ?>" <?= $sel ?>><?= $f ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <span class="field-label">Sexo</span>
          <div class="radio-group">
            <label class="radio-item">
              <input type="radio" name="sexo" value="Masculino"
                     <?= $registro["sexo"] === "Masculino" ? "checked" : "" ?>>
              <span class="radio-dot"></span>
              <span class="radio-label">♂ Masculino</span>
            </label>
            <label class="radio-item">
              <input type="radio" name="sexo" value="Femenino"
                     <?= $registro["sexo"] === "Femenino" ? "checked" : "" ?>>
              <span class="radio-dot"></span>
              <span class="radio-label">♀ Femenino</span>
            </label>
          </div>
        </div>

        <div class="divider"></div>

        <div class="field">
          <span class="field-label">Observación</span>
          <textarea name="observacion"
                    placeholder="Escribe cualquier comentario adicional..."><?= htmlspecialchars($registro["observacion"]) ?></textarea>
        </div>

        <div class="btn-row">
          <button type="submit" name="enviar" class="btn btn-primary">
            <?= $editando ? '💾 Actualizar registro' : '→ Enviar encuesta' ?>
          </button>
          <?php if (!$editando): ?>
          <button type="reset" class="btn btn-ghost">Limpiar</button>
          <?php endif; ?>
        </div>

      </div>
    </form>
  </div>

  <footer>© <?= date('Y') ?> Universidad Tecnológica Centro de Bocas del Toro</footer>
</div>

<script>
  // Sincronizar estilos al cargar valores precargados (edición)
  document.querySelectorAll('.check-item input[type="checkbox"]').forEach(cb => {
    const item = cb.closest('.check-item');
    const applyChecked = () => {
      item.style.borderColor = cb.checked ? 'var(--cyan)' : '';
      item.style.background  = cb.checked ? 'var(--cyan-dim)' : '';
    };
    applyChecked();
    cb.addEventListener('change', applyChecked);
  });

  document.querySelectorAll('.radio-item input[type="radio"]').forEach(rb => {
    const applyAll = () => {
      document.querySelectorAll('.radio-item').forEach(ri => {
        const inp = ri.querySelector('input');
        ri.style.borderColor = inp.checked ? 'var(--cyan)' : '';
        ri.style.background  = inp.checked ? 'var(--cyan-dim)' : '';
      });
    };
    rb.addEventListener('change', applyAll);
    if (rb.checked) { setTimeout(applyAll, 0); }
  });
</script>
</body>
</html>