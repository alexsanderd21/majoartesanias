<?php
include("conexion.php");

class VentaModel {
    private $con;

    public function __construct() {
        $this->con = conectar();
    }

    public function buscarCliente($idCliente) {
        $sql = "SELECT * FROM cliente WHERE idCliente = '$idCliente'";
        $query = mysqli_query($this->con, $sql);
        return mysqli_fetch_array($query);
    }

    public function buscarProducto($codigo) {
        $sql = "SELECT * FROM Producto WHERE Codigo = '$codigo'";
        $query = mysqli_query($this->con, $sql);
        return mysqli_fetch_array($query);
    }

    public function agregarProducto($codigo, $cantidad) {
        $producto = $this->buscarProducto($codigo);
        if ($producto) {
            $precioVenta = $producto['PrecioVenta'];
            $total = $precioVenta * $cantidad;
            return ['precioVenta' => $precioVenta, 'total' => $total];
        }
        return null;
    }

    public function realizarVenta($idCliente, $totalVenta, $tipoPago, $montoPago, $productos) {
        $sql = "INSERT INTO Ventas (FechaVenta, IdCliente, TotalVenta) VALUES (NOW(), '$idCliente', '$totalVenta')";
        mysqli_query($this->con, $sql);
        $idVenta = mysqli_insert_id($this->con);

        foreach ($productos as $producto) {
            $codigo = $producto['codigo'];
            $cantidad = $producto['cantidad'];
            $precioVenta = $producto['precioVenta'];
            mysqli_query($this->con, "INSERT INTO DetalleVenta (IdVenta, CodigoProducto, Cantidad, PrecioVenta) VALUES ('$idVenta', '$codigo', '$cantidad', '$precioVenta')");
            mysqli_query($this->con, "UPDATE Producto SET Existencia = Existencia - '$cantidad' WHERE Codigo = '$codigo'");
        }

        if ($montoPago > $totalVenta) {
            $cambio = $montoPago - $totalVenta;
            mysqli_query($this->con, "INSERT INTO Pagos (IdVenta, TipoPago, MontoPago, Cambio) VALUES ('$idVenta', '$tipoPago', '$totalVenta', '$cambio')");
            return "Venta realizada con éxito. Debes dar de cambio: $$cambio";
        } elseif ($montoPago == $totalVenta) {
            mysqli_query($this->con, "INSERT INTO Pagos (IdVenta, TipoPago, MontoPago) VALUES ('$idVenta', '$tipoPago', '$montoPago')");
            return "Venta realizada con éxito.";
        } else {
            $faltante = $totalVenta - $montoPago;
            mysqli_query($this->con, "INSERT INTO Pagos (IdVenta, TipoPago, MontoPago, Estado) VALUES ('$idVenta', '$tipoPago', '$montoPago', 'Parcial')");
            return "Venta parcial. Falta pagar: $$faltante";
        }
    }
}
?>