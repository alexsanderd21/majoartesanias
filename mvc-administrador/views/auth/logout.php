<?php
public function logout() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        die('Acceso inválido');
    }

    session_start();

    // Verificar CSRF token (opcional pero recomendado)
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('Token CSRF no válido');
    }

    $_SESSION = [];
    session_destroy();

    header('Location: index.php?action=login');
    exit;
}
?>