<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dbd";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexion". $conn->connect_error);
}

$sql = "SELECT nombre FROM usuario";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $datos = array();
    while ($row = $result->fetch_assoc()) {
        $datos[] = $row;
    }
}else{
    echo"No se encontraron resultados";
}
$conn->close();
?>