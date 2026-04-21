<?php
session_start();
include("conexion.php");

// verificar si el usuario está logueado
if (!isset($_SESSION['id_usuario'])) {
    echo "Debes iniciar sesión primero";
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$id_vehiculo = $_POST['id_vehiculo'];
$metodo_pago = $_POST['metodo_pago'];

// obtener precio del vehículo
$sqlVehiculo = "SELECT precio, estado FROM vehiculos WHERE id='$id_vehiculo'";
$result = $conn->query($sqlVehiculo);

if ($result->num_rows > 0) {
    $vehiculo = $result->fetch_assoc();

    if ($vehiculo['estado'] == 'vendido') {
        echo "Este vehículo ya fue vendido";
        exit();
    }

    $total = $vehiculo['precio'];

    // insertar venta
    $sql = "INSERT INTO ventas (id_usuario, id_vehiculo, fecha_venta, total, metodo_pago)
    VALUES ('$id_usuario', '$id_vehiculo', NOW(), '$total', '$metodo_pago')";

    if ($conn->query($sql) === TRUE) {

        // actualizar estado del vehículo
        $conn->query("UPDATE vehiculos SET estado='vendido' WHERE id='$id_vehiculo'");

        echo "Compra realizada con éxito";

    } else {
        echo "Error: " . $conn->error;
    }

} else {
    echo "Vehículo no encontrado";
}
?>