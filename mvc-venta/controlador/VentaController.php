<?php
include_once "../modelo/VentaModel.php";

$model = new VentaModel();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    if (isset($_POST['buscarCliente'])) {
        $cliente = $model->buscarCliente($_POST['idCliente']);
        echo json_encode($cliente ?: ['error' => 'Cliente no encontrado']);
        exit;
    }

    if (isset($_POST['buscarProducto'])) {
        $producto = $model->buscarProducto($_POST['codigo']);
        echo json_encode($producto ?: ['error' => 'Producto no encontrado']);
        exit;
    }

    if (isset($_POST['agregarProducto'])) {
        $resultado = $model->agregarProducto($_POST['codigo'], $_POST['cantidad']);
        echo json_encode($resultado ?: ['error' => 'Producto no encontrado']);
        exit;
    }

    if (isset($_POST['realizarVenta'])) {
        $productos = json_decode(stripslashes($_POST['productos']), true);
        $mensaje = $model->realizarVenta(
            $_POST['idCliente'],
            $_POST['totalVenta'],
            $_POST['tipoPago'],
            $_POST['montoPago'],
            $productos
        );
        echo json_encode(['mensaje' => $mensaje]);
        exit;
    }
}
?>