<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Venta</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Venta</h1>
        <form id="form-venta">
            <div class="form-group">
                <label for="idCliente">ID Cliente:</label>
                <input type="text" id="idCliente" name="idCliente" autofocus>
                <button type="button" id="buscar-cliente">Buscar</button>
            </div>
            <div class="form-group">
                <label for="nombreCliente">Nombre Cliente:</label>
                <input type="text" id="nombreCliente" name="nombreCliente" readonly>
            </div>
            <div class="form-group">
                <label for="codigo">Código Producto:</label>
                <input type="text" id="codigo" name="codigo">
                <button type="button" id="buscar-producto">Buscar</button>
            </div>
            <div class="form-group">
                <label for="nombreProducto">Nombre Producto:</label>
                <input type="text" id="nombreProducto" name="nombreProducto" readonly>
            </div>
            <div class="form-group">
                <label for="cantidad">Cantidad:</label>
                <input type="number" id="cantidad" name="cantidad">
                <button type="button" id="agregar-producto">Agregar</button>
            </div>
            <table id="tabla-productos">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Cantidad</th>
                        <th>Precio Venta</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
            <div class="form-group">
                <label for="totalVenta">Total Venta:</label>
                <input type="text" id="totalVenta" name="totalVenta" readonly>
            </div>
            <div class="form-group">
                <label for="tipoPago">Tipo Pago:</label>
                <select id="tipoPago" name="tipoPago">
                    <option value="Efectivo">Efectivo</option>
                    <option value="Tarjeta Débito">Tarjeta Débito</option>
                    <option value="Tarjeta Crédito">Tarjeta Crédito</option>
                </select>
            </div>
            <div class="form-group">
                <label for="montoPago">Monto Pago:</label>
                <input type="number" id="montoPago" name="montoPago">
            </div>
            <button type="submit" id="realizar-venta">Realizar Venta</button>
        </form>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
    <script src="../js/script.js"></script>
</body>
</html>