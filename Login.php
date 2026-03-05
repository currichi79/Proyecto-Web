<script src="JS/Intentos.js"></script>
<?php
session_start();
//Configuracion de la base de datos
$servername="localhost";
$username="root";
$password="";
$dbname="dbd";

// Conexion a la base de datos

$conn = new mysqli ($servername,$username,$password,$dbname);

// verificar la conexion

if ($conn->connect_error){
    die("error en la base de datos:" . $conn->connect_error);
}

// Recibimos los datos

$username = $_POST['username'];
$password = $_POST['password'];

// Buscamos el usuario en la base de datos

$sql = "SELECT * FROM usuario WHERE nombre = '$username'";
$admin="SELECT admin FROM usuario WHERE nombre = '$username'";
$result=$conn->query($sql);
$resulta=$conn->query($admin);
if($result->num_rows > 0){
    // Ususario encontrado
    $row = $result->fetch_assoc();
    $adm = $resulta->fetch_assoc();
    // Comprobamos si la paswword coincide
    if(password_verify($password,$row['password'])){
        if($row['admin'] == '1'){
            $_SESSION['rol']=$row['admin'];
            $_SESSION['nombre']=$row['nombre'];
            header("Location: Admin.php");
            exit();
        }else{
            $_SESSION['rol']=$row['admin'];
            $_SESSION['nombre']=$row['nombre'];
            header("Location: Admin.php");
            exit();
        }
    }else{
        echo '<script>alert("Contraseña incorrecta");</script>';
        header("Location: Index.php");
    }
}else{
    echo "Usuario no encontrado";
    header("Location: Index.php");
}

echo json_encode($adm['admin']);
$conn->close();

?>
