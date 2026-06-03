<?php

require_once("../config/conexion.php");

$fecha = $_POST['fecha'];
$descripcion = $_POST['descripcion'];

$sql = "INSERT INTO citas (fecha, descripcion)
        VALUES ('$fecha', '$descripcion')";

if ($conn->query($sql) === TRUE) {
    echo "Cita registrada";
} else {
    echo "Error: " . $conn->error;
}

?>