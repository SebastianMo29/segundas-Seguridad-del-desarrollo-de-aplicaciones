<?php
include "php/seguridad.php";
include "php/conexion.php";

if ($_SESSION['usuario']['rol'] !== 'veterinario') {
    echo "<script>alert('Acceso no autorizado'); window.location.href='index.html';</script>";
    exit;
}

$mascotas = $conn->query("SELECT * FROM mascotas WHERE estado = 'adoptada'");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Panel Veterinario - Mundo Animal</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
  <style>
    /* Estilos específicos para este formulario */

    main {
      flex-grow: 1;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 30px 20px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
      text-align: left;
    }

    label {
      font-weight: 600;
      color: #333;
      margin-bottom: 6px;
      display: block;
    }

    select, input[type="date"], textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
      font-family: 'Poppins', sans-serif;
      transition: border-color 0.3s ease;
    }

    select:focus, input[type="date"]:focus, textarea:focus {
      border-color: #ff6f61;
      box-shadow: 0 0 8px rgba(255, 111, 97, 0.5);
      outline: none;
    }

    textarea {
      resize: vertical;
      min-height: 80px;
      font-family: 'Poppins', sans-serif;
    }

    button {
      background-color: #ff6f61;
      color: white;
      border: none;
      border-radius: 6px;
      padding: 12px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #e85b50;
    }

    .logout-link {
      display: inline-block;
      margin-bottom: 20px;
      color: #ff6f61;
      font-weight: 600;
      text-decoration: none;
      border: 2px solid #ff6f61;
      padding: 6px 12px;
      border-radius: 6px;
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    .logout-link:hover {
      background-color: #ff6f61;
      color: white;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <header>
    <h1>Mundo Animal</h1>
    <nav>
      <ul>
       
        <li><a href="panel_veterinario.php" class="activo">Panel Veterinario</a></li>
        <li><a href="php/cerrar_sesion.php">Cerrar sesión</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="card" style="max-width: 600px; width: 100%;">
      <h2>Bienvenido, Dr(a). <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?> (Veterinario)</h2>

      

      <h3>Agregar historial médico</h3>
      <form action="php/agregar_historial.php" method="POST">
        <label for="id_mascota">Seleccione una mascota</label>
        <select id="id_mascota" name="id_mascota" required>
          <option value="">Seleccione una mascota</option>
          <?php while ($m = $mascotas->fetch_assoc()): ?>
            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nombre']) ?></option>
          <?php endwhile; ?>
        </select>

        <label for="fecha">Fecha de atención</label>
        <input type="date" id="fecha" name="fecha" required />

        <label for="descripcion">Descripción de la atención</label>
        <textarea id="descripcion" name="descripcion" placeholder="Descripción de la atención" required></textarea>

        <label for="tratamiento">Tratamiento aplicado</label>
        <textarea id="tratamiento" name="tratamiento" placeholder="Tratamiento aplicado" required></textarea>

        <button type="submit">Guardar</button>
      </form>
    </div>
  </main>

  <footer>
    <p>&copy; 2025 Mundo Animal | Plataforma de adopción y cuidado</p>
  </footer>
</body>
</html>
