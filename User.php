<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dbd";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexion". $conn->connect_error);
}

$sql = "SELECT nombre,password FROM usuario";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $datos = array();
    while ($row = $result->fetch_assoc()) {
        $datos[] = $row;
    }
}
$nombrea = $_POST["usernamea"];
$nombre =  $_POST["usernamee"];
$pass =  $_POST["passworde"];
$hashed_password = password_hash($pass, PASSWORD_DEFAULT);
if (!empty($nombre)) {
    // Consulta para actualizar los datos en la base de datos
    $sql = "UPDATE usuario SET nombre = '$nombre' WHERE nombre='$nombrea'";
    if (!empty($pass)) {
        $sql = "UPDATE usuario SET password = '$hashed_password' WHERE nombre='$nombrea'";
    }
    // Ejecutar la consulta
    if ($conn->query($sql) === TRUE) {
        header("Location: Admin.php");
    } else {
        echo 'alert ("Error al actualizar los datos: " . $conn->error)';
        header("Location: EditarUsuario.php");
    }
} else {
    echo 'alert("El nombre no puede estar en blanco")';
    header("Location: EditarUsuario.php");
}

$conn->close();
?>