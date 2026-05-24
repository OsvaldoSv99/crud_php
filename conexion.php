<?php

$dbname = "crud_php";
$dbuser = "root";
$dbpass = "";
$dbhost = "localhost";

$conexion = mysqli_connect( $dbhost, $dbuser, $dbpass, $dbname );
if($conexion->connect_error){
    die("Conexion fallida: " . $conexion->connect_error);
}
?>