<?php
include "php/seguridad.php";
include "php/conexion.php";

if ($_SESSION['usuario']['rol'] !== 'paciente') {
    echo "<script>alert('Acceso no autorizado'); window.location.href='index.html';</script>";
    exit;
}

$especie = $_GET['especie'] ?? '';
$tamaño = $_GET['tamaño'] ?? '';
$edad = $_GET['edad'] ?? '';
$nombre = $_GET['nombre'] ?? '';

$sql = "SELECT * FROM mascotas WHERE estado = 'disponible'";
if ($especie) $sql .= " AND especie = '" . $conn->real_escape_string($especie) . "'";
if ($tamaño) $sql .= " AND tamaño = '" . $conn->real_escape_string($tamaño) . "'";
if ($edad) {
    if ($edad == 'menor1') $sql .= " AND edad < 1";
    elseif ($edad == 'entre1y5') $sql .= " AND edad BETWEEN 1 AND 5";
    elseif ($edad == 'mayor5') $sql .= " AND edad > 5";
}
if ($nombre) $sql .= " AND nombre LIKE '%" . $conn->real_escape_string($nombre) . "%'";

$resultado = $conn->query($sql);

$id_usuario = $_SESSION['usuario']['id'];
$solicitudes = $conn->query("SELECT a.*, m.nombre AS nombre_mascota FROM adopciones a 
  JOIN mascotas m ON a.id_mascota = m.id
  WHERE a.id_usuario = $id_usuario");

$historial = $conn->query("
  SELECT h.*, m.nombre AS nombre_mascota, u.nombre AS veterinario
  FROM historial_medico h
  JOIN mascotas m ON h.id_mascota = m.id
  JOIN usuarios u ON h.id_veterinario = u.id
  JOIN adopciones a ON a.id_mascota = m.id
  WHERE a.id_usuario = $id_usuario AND a.estado = 'aceptada'
  ORDER BY h.fecha DESC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Panel Adoptante - Mundo Animal</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
 
  <style>
    body {
      font-family: 'Poppins', sans-serif;
     background: linear-gradient(135deg, #ff9a9e, #fad0c4);
      margin: 0;
      padding: 0;
    }
    header {
      background-color: #ff6f61;
      color: white;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h1 {
      margin: 0;
      font-weight: 600;
    }
    nav ul {
      list-style: none;
      display: flex;
      margin: 0;
      padding: 0;
      gap: 20px;
    }
    nav a {
      color: white;
      text-decoration: none;
      font-weight: 600;
    }
    nav a:hover,
    nav a.activo {
      text-decoration: underline;
    }
    main {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
      padding: 30px 20px;
      max-width: 1200px;
      margin: 0 auto 50px auto;
    }
    .card {
      background: white;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 2px 10px rgb(0 0 0 / 0.1);
      box-sizing: border-box;
      display: flex;
      flex-direction: column;
    }
    /* Cards width and max-height with scroll */
    .card.filtro {
      flex: 1 1 320px;
      max-width: 400px;
    }
    .card.mascotas {
      flex: 1 1 560px;
      max-width: 600px;
      max-height: 500px;
      overflow-y: auto;
    }
    .card.solicitudes {
      flex: 1 1 320px;
      max-width: 400px;
      max-height: 400px;
      overflow-y: auto;
    }
    .card.historial {
      flex: 1 1 560px;
      max-width: 600px;
      max-height: 400px;
      overflow-y: auto;
    }
    .card.cita {
      flex: 1 1 320px;
      max-width: 400px;
    }

    /* Form styles */
    form.formulario-filtros,
    form.formulario-cita {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
    }
    form.formulario-filtros select,
    form.formulario-filtros input[type="text"],
    form.formulario-cita select,
    form.formulario-cita input[type="datetime-local"],
    form.formulario-cita textarea {
      flex: 1 1 100%;
      min-width: 150px;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 16px;
      transition: border-color 0.3s ease;
      font-family: 'Poppins', sans-serif;
    }
    form.formulario-filtros select:focus,
    form.formulario-filtros input[type="text"]:focus,
    form.formulario-cita select:focus,
    form.formulario-cita input[type="datetime-local"]:focus,
    form.formulario-cita textarea:focus {
      border-color: #ff6f61;
      outline: none;
      box-shadow: 0 0 8px rgba(255, 111, 97, 0.5);
    }
    form.formulario-filtros button,
    form.formulario-cita button {
      background-color: #ff6f61;
      color: white;
      border: none;
      border-radius: 6px;
      padding: 12px 20px;
      font-size: 16px;
      cursor: pointer;
      flex: 1 1 100%;
      max-width: 200px;
      align-self: flex-start;
      transition: background-color 0.3s ease;
    }
    form.formulario-filtros button:hover,
    form.formulario-cita button:hover {
      background-color: #e85b50;
    }

    /* Cards content */
    .mascota-card, .solicitud-card, .historial-card {
      border: 1px solid #ddd;
      padding: 12px;
      margin-bottom: 12px;
      border-radius: 8px;
      background: #fafafa;
      box-shadow: 0 1px 3px rgb(0 0 0 / 0.05);
    }
    .mascota-card img {
      max-width: 100%;
      height: auto;
      border-radius: 8px;
      margin-top: 10px;
    }

  </style>
</head>
<body>

<header>
  <h1>Mundo Animal</h1>
  <nav>
    <ul>
      <li><a href="php/cerrar_sesion.php">Cerrar sesión</a></li>
    </ul>
  </nav>
</header>

<main>

  <div class="card filtro">
    <h3>🔍 Filtrar mascotas</h3>
    <form method="GET" class="formulario-filtros">
      <select name="especie" aria-label="Filtrar por especie">
        <option value="">Todas las especies</option>
        <option value="Perro" <?= $especie == 'Perro' ? 'selected' : '' ?>>Perro</option>
        <option value="Gato" <?= $especie == 'Gato' ? 'selected' : '' ?>>Gato</option>
      </select>
      <select name="tamaño" aria-label="Filtrar por tamaño">
        <option value="">Todos los tamaños</option>
        <option value="pequeño" <?= $tamaño == 'pequeño' ? 'selected' : '' ?>>Pequeño</option>
        <option value="mediano" <?= $tamaño == 'mediano' ? 'selected' : '' ?>>Mediano</option>
        <option value="grande" <?= $tamaño == 'grande' ? 'selected' : '' ?>>Grande</option>
      </select>
      <select name="edad" aria-label="Filtrar por edad">
        <option value="">Todas las edades</option>
        <option value="menor1" <?= $edad == 'menor1' ? 'selected' : '' ?>>Menor a 1 año</option>
        <option value="entre1y5" <?= $edad == 'entre1y5' ? 'selected' : '' ?>>1 a 5 años</option>
        <option value="mayor5" <?= $edad == 'mayor5' ? 'selected' : '' ?>>Mayor a 5 años</option>
      </select>
      <input type="text" name="nombre" placeholder="Buscar por nombre" value="<?= htmlspecialchars($nombre) ?>" aria-label="Buscar por nombre">
      <button type="submit">Aplicar filtros</button>
    </form>
  </div>

  <div class="card mascotas">
    <h3>🐶 Mascotas disponibles</h3>
    <div class="lista-mascotas">
      <?php if ($resultado && $resultado->num_rows > 0): ?>
        <?php while ($row = $resultado->fetch_assoc()): ?>
          <div class="mascota-card">
            <h4><?= htmlspecialchars($row['nombre']); ?> (<?= htmlspecialchars($row['especie']); ?>)</h4>
            <?php if ($row['imagen']): ?>
              <img src="img/<?= htmlspecialchars($row['imagen']); ?>" alt="Foto de <?= htmlspecialchars($row['nombre']); ?>">
            <?php endif; ?>
            <p><strong>Raza:</strong> <?= htmlspecialchars($row['raza']); ?></p>
            <p><strong>Edad:</strong> <?= htmlspecialchars($row['edad']); ?> años</p>
            <p><strong>Tamaño:</strong> <?= htmlspecialchars($row['tamaño']); ?></p>
            <p><?= htmlspecialchars($row['descripcion']); ?></p>
            <form action="php/solicitar_adopcion.php" method="POST">
              <input type="hidden" name="id_mascota" value="<?= $row['id']; ?>">
              <button type="submit">Solicitar Adopción</button>
            </form>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>No se encontraron mascotas que coincidan con los filtros.</p>
      <?php endif; ?>
    </div>
  </div>

  <div class="card solicitudes">
    <h3>📅 Mis solicitudes de adopción</h3>
    <div class="lista-solicitudes">
      <?php if ($solicitudes && $solicitudes->num_rows > 0): ?>
        <?php while ($s = $solicitudes->fetch_assoc()): ?>
          <div class="solicitud-card">
            <strong>Mascota:</strong> <?= htmlspecialchars($s['nombre_mascota']); ?><br>
            <strong>Estado:</strong> <?= ucfirst(htmlspecialchars($s['estado'])); ?><br>
            <strong>Fecha:</strong> <?= htmlspecialchars($s['fecha_solicitud']); ?>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>No tienes solicitudes de adopción.</p>
      <?php endif; ?>
    </div>
  </div>

  <div class="card historial">
    <h3>📋 Historial Médico</h3>
    <div class="lista-historial">
      <?php if ($historial && $historial->num_rows > 0): ?>
        <?php while ($h = $historial->fetch_assoc()): ?>
          <div class="historial-card">
            <strong>Mascota:</strong> <?= htmlspecialchars($h['nombre_mascota']); ?><br>
            <strong>Veterinario:</strong> <?= htmlspecialchars($h['veterinario']); ?><br>
            <strong>Fecha:</strong> <?= htmlspecialchars($h['fecha']); ?><br>
            <strong>Descripción:</strong> <?= htmlspecialchars($h['descripcion']); ?><br>
            <strong>Tratamiento:</strong> <?= htmlspecialchars($h['tratamiento']); ?>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>No hay historial médico disponible.</p>
      <?php endif; ?>
    </div>
  </div>

  <div class="card cita">
    <h3>🗓️ Solicitar cita médica</h3>
    <form action="php/solicitar_cita.php" method="POST" class="formulario-cita">
      <select name="id_mascota" required>
        <option value="">Selecciona tu mascota</option>
        <?php
        $mis_mascotas = $conn->query("
          SELECT m.id, m.nombre FROM mascotas m
          JOIN adopciones a ON a.id_mascota = m.id
          WHERE a.id_usuario = $id_usuario AND a.estado = 'aceptada'
        ");
        while ($m = $mis_mascotas->fetch_assoc()) {
          echo "<option value='" . htmlspecialchars($m['id']) . "'>" . htmlspecialchars($m['nombre']) . "</option>";
        }
        ?>
      </select>

      <select name="id_veterinario" required>
        <option value="">Selecciona veterinario</option>
        <?php
        $vets = $conn->query("SELECT id, nombre FROM usuarios WHERE rol = 'veterinario'");
        while ($v = $vets->fetch_assoc()) {
          echo "<option value='" . htmlspecialchars($v['id']) . "'>" . htmlspecialchars($v['nombre']) . "</option>";
        }
        ?>
      </select>

      <input type="datetime-local" name="fecha" required>
      <textarea name="motivo" placeholder="Motivo de la cita" required></textarea>
      <button type="submit">Solicitar cita</button>
    </form>
  </div>

</main>

<footer style="text-align:center; padding: 15px 10px; background: #eee; font-size: 14px; color: #666;">
  <p>&copy; 2025 Mundo Animal | Plataforma de adopción y cuidado</p>
</footer>

</body>
</html>
