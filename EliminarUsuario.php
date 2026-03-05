<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dbd";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexion". $conn->connect_error);
}
$nombred = $_POST["usernamed"];
if (!empty($nombred)) {
    $sql = "DELETE FROM usuario WHERE nombre='$nombred'";
    if ($conn->query($sql) === TRUE) {
        header("Location: Eliminar.php");
    } else {
        echo 'alert ("Error al Eliminar los datos: " . $conn->error)';
        header("Location: Eliminar.php");
    }
} else {
    echo 'alert("El nombre no puede estar en blanco")';
    header("Location: Eliminar.php");
}

$conn->close();