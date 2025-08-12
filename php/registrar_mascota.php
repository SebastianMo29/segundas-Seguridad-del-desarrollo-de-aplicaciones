<div class="app">
    <div class="card">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'refugio') {
    die("Acceso no autorizado");
}

$nombre = $_POST['nombre'];
$especie = $_POST['especie'];
$raza = $_POST['raza'];
$edad = $_POST['edad'];
$tamanio = $_POST['tamaño'];
$descripcion = $_POST['descripcion'];
$id_refugio = $_SESSION['usuario']['id'];

// Subida de imagen
$imagen = '';
if (!empty($_FILES['imagen']['name'])) {
    $carpetaDestino = "../img/";
    if (!file_exists($carpetaDestino)) {
        mkdir($carpetaDestino, 0777, true);
    }

    $archivo = $carpetaDestino . basename($_FILES["imagen"]["name"]);
    move_uploaded_file($_FILES["imagen"]["tmp_name"], $archivo);
    $imagen = basename($_FILES["imagen"]["name"]);
}

// Insertar en DB
$sql = "INSERT INTO mascotas (nombre, especie, raza, edad, tamaño, descripcion, imagen, id_refugio)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssisssi", $nombre, $especie, $raza, $edad, $tamanio, $descripcion, $imagen, $id_refugio);

if ($stmt->execute()) {
    echo "<script>alert('Mascota registrada con éxito'); window.location.href='../panel_refugio.php';</script>";
} else {
    echo "<script>alert('Error al registrar la mascota'); window.history.back();</script>";
}

</div>