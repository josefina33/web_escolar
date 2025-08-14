 <?php
$host ='localhost';
$usuario ='root';
$contrasena = '';
$base_datos='et1_web';

$conn = new mysqli($host, $usuario, $contrasena, $base_datos);


if ($conn->connect_error){  
    die("Error de conexion:".$conn->connect_error);
}

$conn->set_charset("utf8mb4");