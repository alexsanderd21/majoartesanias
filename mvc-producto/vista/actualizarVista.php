<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once '../modelo/ProductoModelo.php';
$modelo = new ProductoModelo();
$producto = mysqli_fetch_array($modelo->obtenerPorCodigo($_GET['Codigo']));
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualizar Producto</title>
    <link href="../public/css/style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <form action="../controlador/ProductoControlador.php?accion=actualizar" method="POST">
        <input type="hidden" name="Codigo" value="<?= $producto['Codigo'] ?>">
        <input type="text" class="form-control mb-1" name="ArticuloNombre" placeholder="Nombre del artículo" value="<?= $producto['ArticuloNombre'] ?>">
        <input type="number" step="any" class="form-control mb-1" name="PrecioCosto" placeholder="Precio de costo" value="<?= $producto['PrecioCosto'] ?>">
        <input type="number" step="any" class="form-control mb-1" name="PrecioVenta" placeholder="Precio de venta" value="<?= $producto['PrecioVenta'] ?>">
        <input type="number" class="form-control mb-1" name="Existencia" placeholder="Existencia" value="<?= $producto['Existencia'] ?>">
        <input type="number" class="form-control mb-1" name="ExistenciaMinima" placeholder="Existencia mínima" value="<?= $producto['ExistenciaMinima'] ?>">
        <input type="text" class="form-control mb-1" name="GrupoCategoria" placeholder="Categoría" value="<?= $producto['GrupoCategoria'] ?>">
        <input type="submit" class="btn-enviar" value="Actualizar">
    </form>
</div>
</body>
</html>
