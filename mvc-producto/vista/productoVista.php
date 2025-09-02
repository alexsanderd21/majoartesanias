<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once '../modelo/ProductoModelo.php';
$modelo = new ProductoModelo();
$productos = $modelo->obtenerTodos();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos</title>
    <link href="../public/css/style.css" rel="stylesheet">
    <script>
        window.onload = function() {
            document.querySelector('input[name="Codigo"]').focus();
        };
    </script>
</head>

<body>
    <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'agregado') : ?>
        <script>
            alert('Producto agregado con éxito');
        </script>
    <?php endif; ?>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-3">
                <h1 style="text-align: center;">Ingrese datos del Articulo</h1>
                <div style="text-align: center;">
                <img  width="100"  src="../public/imagenes/producto.png" alt="">
                </div>
                <form action="../controlador/ProductoControlador.php?accion=insertar" method="POST">
                    <input type="text" class="form-control mb-2" name="Codigo" placeholder="Código" required>
                    <input type="text" class="form-control mb-2" name="ArticuloNombre" placeholder="Nombre del artículo" required>
                    <input type="number" step="any" class="form-control mb-2" name="PrecioCosto" placeholder="Precio de costo" required>
                    <input type="number" step="any" class="form-control mb-2" name="PrecioVenta" placeholder="Precio de venta" required>
                    <input type="number" class="form-control mb-2" name="Existencia" placeholder="Existencia" required>
                    <input type="number" class="form-control mb-2" name="ExistenciaMinima" placeholder="Existencia mínima" required>
                    <input type="text" class="form-control mb-2" name="GrupoCategoria" placeholder="Categoría" required>
                    <input type="submit" class="btn-enviar" value="Guardar">
                </form>
                <br>
            </div>

            <div class="col-md-7">
                <table class="table">
                    <thead class="table-success table-striped">
                        <tr>
                            <th style="text-align: center;"><img width="40" src="../public/imagenes/barcode.png" alt=""></th>
                            <th style="text-align: center;"><img width="40" src="../public/imagenes/articulo.png" alt=""></th>
                            <th style="text-align: center;"><img width="40" src="../public/imagenes/preciocosto.png" alt=""></th>
                            <th style="text-align: center;"><img width="40" src="../public/imagenes/precioventa.png" alt=""></th>
                            <th style="text-align: center;"><img width="40" src="../public/imagenes/existencia.png" alt=""></th>
                            <th style="text-align: center;"><img width="40" src="../public/imagenes/existenciaminima.png" alt=""></th>
                            <th style="text-align: center;"><img width="40" src="../public/imagenes/categoria.png" alt=""></th>
                            <th style="text-align: center;"><img width="40" src="../public/imagenes/editar.png" alt=""></th>
                            <th style="text-align: center;"><img width="40" src="../public/imagenes/eliminar.png" alt=""></th>
                            
                            
                            

                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_array($productos)) { ?>
                            <tr>
                                <td><?= $row['Codigo'] ?></td>
                                <td><?= $row['ArticuloNombre'] ?></td>
                                <td><?= $row['PrecioCosto'] ?></td>
                                <td><?= $row['PrecioVenta'] ?></td>
                                <td><?= $row['Existencia'] ?></td>
                                <td><?= $row['ExistenciaMinima'] ?></td>
                                <td><?= $row['GrupoCategoria'] ?></td>
                                <td><a href="actualizarVista.php?Codigo=<?= $row['Codigo'] ?>" class="btn-editar">Editar</a></td>
                                <td>
                                    <a href="../controlador/ProductoControlador.php?accion=eliminar&Codigo=<?= $row['Codigo'] ?>"
                                        class="btn-eliminar"
                                        onclick="return confirm('¿Estás seguro de que deseas eliminar este producto?');">
                                        Eliminar
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>