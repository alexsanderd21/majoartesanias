<?php
class Cliente {
    private $con;

    public function __construct($con) {
        $this->con = $con;
    }

    // Obtener todos los clientes
    public function all() {
        $sql = "SELECT * FROM cliente";
        return mysqli_query($this->con, $sql);
    }

    // Buscar cliente por cédula
    public function find($id) {
        $sql = "SELECT * FROM cliente WHERE idCliente = ?";
        $stmt = mysqli_prepare($this->con, $sql);
        mysqli_stmt_bind_param($stmt, "s", $id);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_get_result($stmt);
    }

    // Insertar cliente nuevo con validación de duplicado
    public function insert($data) {
        // Validación de campos obligatorios
        if (empty($data['idCliente']) || empty($data['NombresyApellidos']) || empty($data['telefono']) || empty($data['correo']) || empty($data['direccion'])) {
            throw new Exception("Todos los campos son obligatorios.");
        }

        // Verificar si ya existe un cliente con ese ID
        $sql_check = "SELECT COUNT(*) FROM cliente WHERE idCliente = ?";
        $stmt_check = mysqli_prepare($this->con, $sql_check);
        mysqli_stmt_bind_param($stmt_check, "s", $data['idCliente']);
        mysqli_stmt_execute($stmt_check);
        mysqli_stmt_bind_result($stmt_check, $count);
        mysqli_stmt_fetch($stmt_check);
        mysqli_stmt_close($stmt_check);

        if ($count > 0) {
            throw new Exception("Ya existe un cliente con esta cédula.");
        }

        // Insertar cliente nuevo
        $sql = "INSERT INTO cliente (idCliente, NombresyApellidos, telefono, correo, direccion) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($this->con, $sql);
        mysqli_stmt_bind_param($stmt, "sssss", $data['idCliente'], $data['NombresyApellidos'], $data['telefono'], $data['correo'], $data['direccion']);
        return mysqli_stmt_execute($stmt);
    }

    // Actualizar datos del cliente
    public function update($data) {
        $sql = "UPDATE cliente SET NombresyApellidos=?, telefono=?, correo=?, direccion=? WHERE idCliente=?";
        $stmt = mysqli_prepare($this->con, $sql);
        mysqli_stmt_bind_param($stmt, "sssss", $data['NombresyApellidos'], $data['telefono'], $data['correo'], $data['direccion'], $data['idCliente']);
        return mysqli_stmt_execute($stmt);
    }

    // Eliminar cliente por cédula
    public function delete($id) {
        $sql = "DELETE FROM cliente WHERE idCliente = ?";
        $stmt = mysqli_prepare($this->con, $sql);
        mysqli_stmt_bind_param($stmt, "s", $id);
        return mysqli_stmt_execute($stmt);
    }
}
?>
