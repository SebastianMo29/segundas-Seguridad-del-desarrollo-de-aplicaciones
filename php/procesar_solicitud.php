<div class="app">
    <div class="card">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<?php
include "conexion.php";
session_start();

if ($_SESSION['usuario']['rol'] !== 'refugio') {
    die("Acceso denegado");
}

$id_adopcion = $_POST['id_adopcion'] ?? null;
$accion = $_POST['accion'] ?? null;

if (!$id_adopcion || !$accion) {
    die("Datos inválidos");
}

$estado = ($accion === 'aceptar') ? 'aceptada' : 'rechazada';

$sql = "UPDATE adopciones SET estado = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $estado, $id_adopcion);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    header("Location: ../panel_refugio.php?mensaje=actualizado");
} else {
    echo "Error al actualizar solicitud.";
}

</div>