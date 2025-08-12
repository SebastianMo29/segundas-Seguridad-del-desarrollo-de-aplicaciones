
<?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$bd = "plataforma_adopcion";

$conn = new mysqli($host, $usuario, $contrasena, $bd);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
<?php
$conexion = mysqli_connect("local host", "root", "", "plataforma_adopcion");

if (!$conexion) {
    die("Error al conectar con la base de datos: " . mysqli_connect_error());
}
?>

</div>