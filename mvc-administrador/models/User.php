<?php
class User {
    private $con;

    public function __construct($con) {
        $this->con = $con;
    }

    public function findByUsername($usuario) {
        $sql = "SELECT * FROM usuarios WHERE usuario = ?";
        $stmt = mysqli_prepare($this->con, $sql);
        mysqli_stmt_bind_param($stmt, "s", $usuario);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_get_result($stmt);
    }

    public function register($usuario, $clave) {
        $hash = password_hash($clave, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (usuario, clave) VALUES (?, ?)";
        $stmt = mysqli_prepare($this->con, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $usuario, $hash);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            throw new Exception(mysqli_error($this->con));
        }
        return mysqli_affected_rows($this->con) > 0;
    }

    public function authenticate($usuario, $clave) {
        $result = $this->findByUsername($usuario);
        if (!$result) {
            return false;
        }
        $user = mysqli_fetch_assoc($result);
        if ($user && password_verify($clave, $user['clave'])) {
            return $user;
        }
        return false;
    }
}
?>