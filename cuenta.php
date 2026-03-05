<?php
//Configuracion de la base de datos
$servername="localhost";
$username="root";
$password="";
$dbname="dbd";

// Conexion a la base de datos

$conn = new mysqli($servername,$username,$password,$dbname);

// verificar la conexion

if ($conn->connect_error){
    die("error en la base de datos:" . $conn->connect_error);
}

// Recibimos los datos

$username = $_POST['username'];
$password = $_POST['password'];
$password1 = $_POST['password1'];
$admin = $_POST['admin'];

//Encriptamos la contraseña password_hash()
if($password==$password1){
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
if($admin==='admin'){
    $sql = "INSERT INTO usuario (nombre, password, admin) VALUES ('$username','$hashed_password',TRUE)";
}else{
$sql = "INSERT INTO usuario (nombre, password, admin) VALUES ('$username','$hashed_password',FALSE)";
}
if($conn->query($sql) === TRUE){
    echo "Registro con exito";
    header("Location:Index.php");
    exit();
}else{
    echo "Error al registrar el usuario" . $conn->error;
}
}else{
    echo "Las contraseñas no coinciden";
}

$conn->close();

?>