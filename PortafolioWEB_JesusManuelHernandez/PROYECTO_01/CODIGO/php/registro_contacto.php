<?php

require_once("../config/conexion.php");

$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];
$email = $_POST['email'];

$sql = "INSERT INTO contactos (nombre, telefono, email)
        VALUES ('$nombre', '$telefono', '$email')";

if ($conn->query($sql) === TRUE) {
    echo "Contacto registrado";
} else {
    echo "Error: " . $conn->error;
}

?>