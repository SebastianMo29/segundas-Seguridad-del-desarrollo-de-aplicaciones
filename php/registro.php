
<?php
include "conexion.php";

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
$rol = $_POST['rol'];

$sql = "INSERT INTO usuarios (nombre, correo, contrasena, rol) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $nombre, $correo, $contrasena, $rol);

if ($stmt->execute()) {
    echo "<script>alert('Registro exitoso'); window.location.href='../index.html';</script>";
} else {
    echo "<script>alert('Error al registrar'); window.history.back();</script>";
}

$stmt->close();
$conn->close();
?>

