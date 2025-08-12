
<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'paciente') {
    die("Acceso denegado");
}

$id_usuario = $_SESSION['usuario']['id'];
$id_mascota = $_POST['id_mascota'] ?? null;

if (!$id_mascota) {
    die("Mascota no válida");
}

// Verificar si ya hay una solicitud
$verifica = $conn->prepare("SELECT * FROM adopciones WHERE id_usuario = ? AND id_mascota = ?");
$verifica->bind_param("ii", $id_usuario, $id_mascota);
$verifica->execute();
$res = $verifica->get_result();

if ($res->num_rows > 0) {
    echo "<script>alert('Ya solicitaste esta adopción.'); window.history.back();</script>";
    exit;
}

// Insertar solicitud
$stmt = $conn->prepare("INSERT INTO adopciones (id_usuario, id_mascota) VALUES (?, ?)");
$stmt->bind_param("ii", $id_usuario, $id_mascota);

if ($stmt->execute()) {
    echo "<script>alert('Solicitud enviada'); window.location.href='../panel_paciente.php';</script>";
} else {
    echo "<script>alert('Error al solicitar adopción'); window.history.back();</script>";
}

