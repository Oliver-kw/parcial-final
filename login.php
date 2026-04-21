<?php
session_start();
include("conexion.php");

if (!isset($_POST['correo']) || !isset($_POST['password'])) {
    echo "Por favor, completa el formulario de login.";
    exit();
}

$correo = $_POST['correo'];
$password = $_POST['password'];


$stmt = $conn->prepare("SELECT * FROM usuarios WHERE correo = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        $_SESSION['id_usuario'] = $user['id'];
        $_SESSION['nombre'] = $user['nombre'];

        header("Location: comprar.html");
    } else {
        echo "Contraseña incorrecta";
    }

} else {
    echo "Usuario no existe";
}
header("Location: compra.html");
$stmt->close();
?>