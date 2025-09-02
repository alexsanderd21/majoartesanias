<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once '../modelo/ProductoModelo.php';

$modelo = new ProductoModelo();

$accion = $_GET['accion'] ?? '';

switch ($accion) {
    case 'insertar':
        if ($modelo->existeCodigo($_POST['Codigo'])) {
            echo "<script>alert('El código ya existe'); window.location.href='../vista/productoVista.php';</script>";
        } else {
            $modelo->insertar($_POST);
            header("Location: ../vista/productoVista.php?mensaje=agregado");

        }
        break;

    case 'actualizar':
        $modelo->actualizar($_POST);
        header("Location: ../vista/productoVista.php");
        break;

    case 'eliminar':
        $modelo->eliminar($_GET['Codigo']);
        header("Location: ../vista/productoVista.php");
        break;

    default:
        header("Location: ../vista/productoVista.php");
        break;
}
?>
