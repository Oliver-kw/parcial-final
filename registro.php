<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// verificar si ya existe el correo
$sql_verificar = "SELECT * FROM usuarios WHERE correo='$correo'";
$result = $conn->query($sql_verificar);

if ($result->num_rows > 0) {
    echo "Este correo ya está registrado";
    exit();
}

// insertar usuario
$sql = "INSERT INTO usuarios (nombre, correo, password)
VALUES ('$nombre', '$correo', '$password')";

if ($conn->query($sql) === TRUE) {
    echo "Usuario registrado correctamente";
} else {
    echo "Error: " . $conn->error;
}
?>