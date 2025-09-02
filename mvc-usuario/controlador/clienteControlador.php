<?php
session_start();
include("../modelo/clienteModelo.php");

$clientes = obtenerClientes();
include("../vista/inicioVista.php");
?>