<?php
include "conexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';
    $rol = $_POST['rol'] ?? '';

    if (empty($nombre) || empty($correo) || empty($contrasena) || empty($rol)) {
        echo "<script>alert('Por favor, completa todos los campos.'); window.history.back();</script>";
        exit;
    }

    $hash_contrasena = password_hash($contrasena, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nombre, correo, contraseña, rol) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo "<script>alert('Error en la preparación de la consulta.'); window.history.back();</script>";
        exit;
    }

    $stmt->bind_param("ssss", $nombre, $correo, $hash_contrasena, $rol);

    if ($stmt->execute()) {
        echo "<script>alert('Registro exitoso'); window.location.href='../index.html';</script>";
    } else {
        echo "<script>alert('Error al registrar: ".htmlspecialchars($stmt->error)."'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    header('Location: registro.php');
    exit;
}
?>
