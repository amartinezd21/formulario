<?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "registrobd";

$conexion = new mysqli($host, $usuario, $contrasena, $base_datos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$nombre = $_POST['nombre'];
$email = $_POST['correo'];

$sql = "INSERT INTO usuarios (nombre, email) VALUES ('$nombre', '$email')";

if ($conexion->query($sql) === TRUE) {
    echo "Registro exitoso";
} else {
    echo "Error: " . $sql . "<br>" . $conexion->error;
}

$conexion->close();
?>