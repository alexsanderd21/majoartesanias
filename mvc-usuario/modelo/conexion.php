<?php
function conectar(){
    $host = "localhost";
    $puerto = "3306";
    $usuario = "root";
    $contrasena = "";
    $bd = "majoartesanias";

    $con = mysqli_connect($host, $usuario, $contrasena);
    mysqli_select_db($con, $bd);
    return $con;
}
?>