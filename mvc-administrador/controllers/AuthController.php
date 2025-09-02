<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $model;

    public function __construct($con) {
        $this->model = new User($con);
    }

    public function showLogin() {
        include __DIR__ . '/../views/auth/login.php';
    }

    public function login($data) {
        session_start();
        
        // Verifica si existen los datos
        $usuario = $data['usuario'] ?? null;
        $clave = $data['clave'] ?? null;

        if (!$usuario || !$clave) {
            $error = "Faltan datos.";
            include __DIR__ . '/../views/auth/login.php';
            return;
        }

        $user = $this->model->authenticate($usuario, $clave);
        if ($user) {
            $_SESSION['user'] = $user['usuario'];
            header('Location: index.php');
            return;
        } else {
            $error = "Credenciales incorrectas.";
            include __DIR__ . '/../views/auth/login.php';
            return;
        }
    }

    public function showRegister() {
        include __DIR__ . '/../views/auth/register.php';
    }

    public function register($data) {
        // Verifica si existen los datos
        $usuario = $data['usuario'] ?? null;
        $clave = $data['clave'] ?? null;

        if (!$usuario || !$clave) {
            $error = "Faltan datos.";
            include __DIR__ . '/../views/auth/register.php';
            return;
        }

        $exists = $this->model->findByUsername($usuario);
        if (mysqli_num_rows($exists) > 0) {
            $error = "El usuario ya existe.";
            include __DIR__ . '/../views/auth/register.php';
            return;
        }
        try {
            $success = $this->model->register($usuario, $clave);
            if ($success) {
                header('Location: index.php?action=login');
                return;
            } else {
                $error = "Error al registrar usuario.";
                include __DIR__ . '/../views/auth/register.php';
                return;
            }
        } catch (Exception $e) {
            $error = "Error al registrar usuario: " . $e->getMessage();
            include __DIR__ . '/../views/auth/register.php';
            return;
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header('Location: index.php?action=login');
        return;
    }
}
?>