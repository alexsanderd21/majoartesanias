<?php
include("conexion.php");

function obtenerClientes() {
    $con = conectar();
    $sql = "SELECT * FROM cliente";
    return mysqli_query($con, $sql);
}

function insertarCliente($idCliente, $NombresyApellidos, $telefono, $correo, $direccion) {
    $con = conectar();

    $sql_verificar = "SELECT * FROM cliente WHERE idCliente = '$idCliente'";
    $query_verificar = mysqli_query($con, $sql_verificar);

    if (mysqli_num_rows($query_verificar) > 0) {
        return "existe";
    } else {
        $sql = "INSERT INTO cliente (idCliente, NombresyApellidos, telefono, correo, direccion) 
                VALUES ('$idCliente','$NombresyApellidos','$telefono','$correo','$direccion')";
        return mysqli_query($con, $sql) ? "exito" : "error";
    }
}
?>