
<?php
session_start();
include "conexion.php";

//include "csrf.php"; // asegúrate que apunta a php/csrf.php
//if (!isset($_POST['csrf_token']) || !verificarTokenCSRF($_POST['csrf_token'])) {
 //   die("Solicitud inválida: token CSRF incorrecto.");
//}

$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];

$sql = "SELECT * FROM usuarios WHERE correo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $usuario = $result->fetch_assoc();
    if (password_verify($contrasena, $usuario['contrasena'])) {
        $_SESSION['usuario'] = $usuario;

        // Redirección por rol
        switch ($usuario['rol']) {
            case 'refugio':
                header("Location: ../panel_refugio.php");
                break;
            case 'veterinario':
                header("Location: ../panel_veterinario.php");
                break;
            case 'paciente':
                header("Location: ../panel_paciente.php");
                break;
        }
        exit;
    }
}

echo "<script>alert('Credenciales incorrectas'); window.history.back();</script>";
?>

</div>