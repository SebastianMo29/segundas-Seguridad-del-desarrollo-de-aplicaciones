<div class="app">
    <div class="card">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<?php
session_start();
include "conexion.php";

if ($_SESSION['usuario']['rol'] !== 'paciente') {
    die("Acceso denegado");
}

$id_usuario = $_SESSION['usuario']['id'];
$id_mascota = $_POST['id_mascota'];
$id_veterinario = $_POST['id_veterinario'];
$fecha = $_POST['fecha'];
$motivo = $_POST['motivo'];

$sql = "INSERT INTO citas (id_mascota, id_usuario, id_veterinario, fecha, motivo)
        VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iiiss", $id_mascota, $id_usuario, $id_veterinario, $fecha, $motivo);

if ($stmt->execute()) {
    echo "<script>alert('Cita solicitada'); window.location.href='../panel_paciente.php';</script>";
} else {
    echo "<script>alert('Error al solicitar la cita'); window.history.back();</script>";
}

</div>