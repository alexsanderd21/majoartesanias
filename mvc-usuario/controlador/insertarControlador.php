<?php
session_start();
include("../modelo/clienteModelo.php");

$idCliente = $_POST['idCliente'];
$NombresyApellidos = $_POST['NombresyApellidos'];
$telefono = $_POST['telefono'];
$correo = $_POST['correo'];
$direccion = $_POST['direccion'];

$resultado = insertarCliente($idCliente, $NombresyApellidos, $telefono, $correo, $direccion);

if ($resultado === "existe") {
    echo "<script>alert('El ID $idCliente ya existe'); window.location.href='../vista/inicioVista.php';</script>";
} elseif ($resultado === "exito") {
    $_SESSION['registro_exitoso'] = true;
    header('Location: ../vista/inicioVista.php');
} else {
    echo "Error al insertar datos";
}
?>