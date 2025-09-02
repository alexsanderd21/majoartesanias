<?php
function conectar() {
    $host = "localhost";
    $usuario = "root";
    $contrasena = "";
    $bd = "majoartesanias";

    $con = mysqli_connect($host, $usuario, $contrasena, $bd);
    if (!$con) {
        die("Error de conexión: " . mysqli_connect_error());
    }
    return $con;
}
?>
