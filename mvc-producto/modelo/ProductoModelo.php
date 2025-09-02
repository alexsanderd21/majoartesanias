<?php

include_once __DIR__ . '/../config/conexion.php';


class ProductoModelo {
    private $con;

    public function __construct() {
        $this->con = conectar();
    }

    public function obtenerTodos() {
        $sql = "SELECT * FROM Producto";
        return mysqli_query($this->con, $sql);
    }

    public function obtenerPorCodigo($codigo) {
        $sql = "SELECT * FROM Producto WHERE Codigo = '$codigo'";
        return mysqli_query($this->con, $sql);
    }

    public function insertar($datos) {
        extract($datos);
        $sql = "INSERT INTO Producto (Codigo, ArticuloNombre, PrecioCosto, PrecioVenta, Existencia, ExistenciaMinima, GrupoCategoria)
                VALUES ('$Codigo','$ArticuloNombre','$PrecioCosto','$PrecioVenta','$Existencia','$ExistenciaMinima','$GrupoCategoria')";
        return mysqli_query($this->con, $sql);
    }

    public function actualizar($datos) {
        extract($datos);
        $sql = "UPDATE Producto SET ArticuloNombre='$ArticuloNombre', PrecioCosto='$PrecioCosto', PrecioVenta='$PrecioVenta',
                Existencia='$Existencia', ExistenciaMinima='$ExistenciaMinima', GrupoCategoria='$GrupoCategoria'
                WHERE Codigo='$Codigo'";
        return mysqli_query($this->con, $sql);
    }

    public function eliminar($codigo) {
        $sql = "DELETE FROM Producto WHERE Codigo = '$codigo'";
        return mysqli_query($this->con, $sql);
    }

    public function existeCodigo($codigo) {
        $sql = "SELECT * FROM Producto WHERE Codigo = '$codigo'";
        $query = mysqli_query($this->con, $sql);
        return mysqli_num_rows($query) > 0;
    }
}
?>
<?php // Archivo vacío ?>