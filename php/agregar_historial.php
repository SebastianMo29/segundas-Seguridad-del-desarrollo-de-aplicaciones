<div class="app">
    <div class="card">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<?php
session_start();
include "conexion.php";

if ($_SESSION['usuario']['rol'] !== 'veterinario') {
    die("Acceso no autorizado");
}

$id_veterinario = $_SESSION['usuario']['id'];
$id_mascota = $_POST['id_mascota'];
$fecha = $_POST['fecha'];
$descripcion = $_POST['descripcion'];
$tratamiento = $_POST['tratamiento'];

$sql = "INSERT INTO historial_medico (id_mascota, id_veterinario, fecha, descripcion, tratamiento)
        VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iisss", $id_mascota, $id_veterinario, $fecha, $descripcion, $tratamiento);

if ($stmt->execute()) {
    echo "<script>alert('Historial agregado'); window.location.href='../panel_veterinario.php';</script>";
} else {
    echo "<script>alert('Error al guardar'); window.history.back();</script>";
}

</div>