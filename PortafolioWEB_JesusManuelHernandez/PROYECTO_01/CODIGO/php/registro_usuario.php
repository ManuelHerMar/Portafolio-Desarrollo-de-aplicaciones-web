<?php

require_once("../config/conexion.php");

// Obtener datos del formulario
$nombre = $_POST['nombre'];
$email = $_POST['email'];
$password = sha1($_POST['password']);

// Insertar en base de datos
$sql = "INSERT INTO usuarios (nombre, email, password)
        VALUES ('$nombre', '$email', '$password')";

if ($conn->query($sql) === TRUE) {
    echo "Usuario registrado correctamente";
} else {
    echo "Error: " . $conn->error;
}

?>