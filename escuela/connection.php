<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$db="escuela";

$conn = mysqli_connect($servidor,$usuario,$clave,$db);
if(!$conn){
    die("Error de conexion: ". mysqli_connect_error());
}
?>
