<?php
include "php/seguridad.php";
if ($_SESSION['usuario']['rol'] !== 'refugio') {
    echo "<script>alert('Acceso no autorizado'); window.location.href='index.html';</script>";
    exit;
}

include "php/conexion.php";

// Cambiar estado mascota con seguridad
if (isset($_POST['cambiar_estado'])) {
    $id_mascota = intval($_POST['id_mascota']);
    $nuevo_estado = $conexion->real_escape_string($_POST['nuevo_estado']);

    $stmt = $conexion->prepare("UPDATE mascotas SET estado = ? WHERE id = ?");
    $stmt->bind_param("si", $nuevo_estado, $id_mascota);

    if ($stmt->execute()) {
        echo "<script>alert('Estado actualizado con éxito');</script>";
    } else {
        echo "<script>alert('Error al actualizar el estado');</script>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Panel Refugio - Mundo Animal</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    /* Reset y tipografía */
    * {
      box-sizing: border-box;
    }
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0; padding: 0;
      background: linear-gradient(135deg, #ff9a9e, #fad0c4);
      color: #333;
    }

    /* Contenedor principal */
    .app {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
    }

    /* Header */
    header {
      background-color: #ff6f61;
      color: white;
      padding: 20px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-radius: 8px 8px 0 0;
      box-shadow: 0 3px 6px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }
    header h1 {
      font-weight: 600;
      margin: 0;
      font-size: 1.8rem;
    }
    nav ul {
      list-style: none;
      margin: 0; padding: 0;
      display: flex;
      gap: 20px;
    }
    nav a {
      color: white;
      text-decoration: none;
      font-weight: 600;
      transition: opacity 0.3s;
    }
    nav a:hover {
      opacity: 0.8;
    }

    /* Sección de bienvenida y formulario */
    .form-wrapper {
      background: white;
      padding: 25px 30px;
      border-radius: 8px;
      box-shadow: 0 1px 6px rgb(0 0 0 / 0.1);
      margin-bottom: 40px;
    }
    .form-wrapper h2 {
      margin-top: 0;
      font-weight: 600;
      font-size: 1.5rem;
      margin-bottom: 20px;
    }
    .form-wrapper h3 {
      font-weight: 600;
      font-size: 1.3rem;
      margin-bottom: 15px;
      color: #ff6f61;
    }
    form input[type="text"],
    form input[type="number"],
    form select,
    form textarea,
    form input[type="file"] {
      width: 100%;
      padding: 12px 15px;
      margin-bottom: 15px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 16px;
      transition: border-color 0.3s;
      font-family: 'Poppins', sans-serif;
    }
    form input[type="text"]:focus,
    form input[type="number"]:focus,
    form select:focus,
    form textarea:focus {
      border-color: #ff6f61;
      outline: none;
      box-shadow: 0 0 6px rgba(255, 111, 97, 0.5);
    }
    form textarea {
      resize: vertical;
      min-height: 80px;
    }
    form button {
      background-color: #ff6f61;
      color: white;
      border: none;
      padding: 14px 25px;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      transition: background-color 0.3s;
      width: 100%;
      max-width: 220px;
    }
    form button:hover {
      background-color: #e85b50;
    }

    /* Tablas */
    h3 {
      color: #ff6f61;
      margin-bottom: 15px;
      font-weight: 600;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 1px 6px rgb(0 0 0 / 0.1);
      margin-bottom: 40px;
    }
    table thead {
      background-color: #ff6f61;
      color: white;
      font-weight: 600;
    }
    table th, table td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #ddd;
      vertical-align: middle;
      font-size: 15px;
    }
    table tr:hover {
      background-color: #ffe3df;
    }
    /* Botones en tabla */
    form.inline-form {
      display: inline-block;
      margin: 0 5px;
    }
    form.inline-form button {
      background-color: #ff6f61;
      border: none;
      color: white;
      padding: 7px 12px;
      border-radius: 6px;
      font-size: 14px;
      cursor: pointer;
      transition: background-color 0.3s;
    }
    form.inline-form button:hover {
      background-color: #e85b50;
    }

    /* Select cambio estado mascota */
    select.select-estado {
      padding: 6px 8px;
      font-size: 14px;
      border-radius: 6px;
      border: 1px solid #ccc;
      margin-right: 10px;
      min-width: 120px;
      vertical-align: middle;
      font-family: 'Poppins', sans-serif;
    }
    button.btn-actualizar {
      padding: 7px 15px;
      font-size: 14px;
      font-weight: 600;
    }

    /* Responsive */
    @media (max-width: 900px) {
      header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
      }
      nav ul {
        justify-content: center;
      }
      table, .form-wrapper {
        overflow-x: auto;
      }
      table th, table td {
        white-space: nowrap;
      }
    }
    
  </style>
</head>
<body>
  <div class="app">

    <header>
      <h1>Mundo Animal</h1>
      <nav>
        <ul>
          <li><a href="php/cerrar_sesion.php">Cerrar sesión</a></li>
        </ul>
      </nav>
    </header>

    <section class="form-wrapper">
      <h2>Bienvenido, <?= htmlspecialchars($_SESSION['usuario']['nombre']); ?> (Refugio)</h2>

      <h3>📋 Registrar nueva mascota</h3>
      <form action="php/registrar_mascota.php" method="POST" enctype="multipart/form-data" autocomplete="off">
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="text" name="especie" placeholder="Especie" required>
        <input type="text" name="raza" placeholder="Raza">
        <input type="number" name="edad" placeholder="Edad (años)" min="0" max="50">
        <select name="tamaño" required>
          <option value="" disabled selected>Tamaño</option>
          <option value="pequeño">Pequeño</option>
          <option value="mediano">Mediano</option>
          <option value="grande">Grande</option>
        </select>
        <textarea name="descripcion" placeholder="Descripción de la mascota"></textarea>
        <input type="file" name="imagen" accept="image/*">
        <button type="submit">Registrar Mascota</button>
      </form>
    </section>

    <?php
    // Solicitudes de adopción pendientes
    $sql = "SELECT a.id AS id_adopcion, m.nombre AS mascota, u.nombre AS solicitante, a.estado
            FROM adopciones a
            JOIN mascotas m ON a.id_mascota = m.id
            JOIN usuarios u ON a.id_usuario = u.id
            WHERE a.estado = 'pendiente'";
    $resultado = $conexion->query($sql);
    ?>

    <section>
      <h3>📥 Solicitudes de Adopción Pendientes</h3>
      <?php if ($resultado && $resultado->num_rows > 0): ?>
        <table>
          <thead>
            <tr>
              <th>Mascota</th>
              <th>Solicitante</th>
              <th>Estado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($fila = $resultado->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($fila['mascota']) ?></td>
                <td><?= htmlspecialchars($fila['solicitante']) ?></td>
                <td><?= htmlspecialchars($fila['estado']) ?></td>
                <td>
                  <form class="inline-form" action="php/procesar_solicitud.php" method="POST">
                    <input type="hidden" name="id_adopcion" value="<?= intval($fila['id_adopcion']) ?>">
                    <input type="hidden" name="accion" value="aceptar">
                    <button type="submit" title="Aceptar solicitud">Aceptar</button>
                  </form>
                  <form class="inline-form" action="php/procesar_solicitud.php" method="POST">
                    <input type="hidden" name="id_adopcion" value="<?= intval($fila['id_adopcion']) ?>">
                    <input type="hidden" name="accion" value="rechazar">
                    <button type="submit" title="Rechazar solicitud">Rechazar</button>
                  </form>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p>No hay solicitudes pendientes.</p>
      <?php endif; ?>
    </section>

    <section>
      <h3>🐾 Gestión de Mascotas</h3>
      <table>
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Especie</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $id_refugio = intval($_SESSION['usuario']['id']);
          $stmt = $conexion->prepare("SELECT * FROM mascotas WHERE id_refugio = ?");
          $stmt->bind_param("i", $id_refugio);
          $stmt->execute();
          $result = $stmt->get_result();
          while ($row = $result->fetch_assoc()):
          ?>
          <tr>
            <td><?= htmlspecialchars($row['nombre']) ?></td>
            <td><?= htmlspecialchars($row['especie']) ?></td>
            <td><?= htmlspecialchars($row['estado']) ?></td>
            <td>
              <form method="POST" action="" style="display:inline-flex; align-items:center; gap:10px;">
                <input type="hidden" name="id_mascota" value="<?= intval($row['id']) ?>">
                <select name="nuevo_estado" class="select-estado" required>
                  <option value="disponible" <?= $row['estado'] === 'disponible' ? 'selected' : '' ?>>Disponible</option>
                  <option value="adoptada" <?= $row['estado'] === 'adoptada' ? 'selected' : '' ?>>Adoptada</option>
                </select>
                <button type="submit" name="cambiar_estado" class="btn-actualizar" title="Actualizar estado">Actualizar</button>
              </form>
            </td>
          </tr>
          <?php endwhile; $stmt->close(); ?>
        </tbody>
      </table>
    </section>

    <footer style="text-align:center; margin: 40px 0 20px 0; color: #999; font-size: 14px;">
      &copy; 2025 Mundo Animal | Plataforma de adopción y cuidado
    </footer>

  </div>
</body>
</html>
