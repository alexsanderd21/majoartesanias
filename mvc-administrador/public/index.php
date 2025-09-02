<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/ClienteController.php';
require_once __DIR__ . '/../controllers/AuthController.php';

$con = conectar();
$clienteController = new ClienteController($con);
$authController = new AuthController($con);

$action = $_GET['action'] ?? 'index';

$publicActions = ['login', 'register', 'logout'];

// Si la acción NO es pública y no hay usuario en sesión, redirige a login
if (!in_array($action, $publicActions) && !isset($_SESSION['user'])) {
    header('Location: index.php?action=login');
    exit();
}

switch($action) {
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $authController->login($_POST);
        } else {
            $authController->showLogin();
        }
        break;
    case 'register':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $authController->register($_POST);
        } else {
            $authController->showRegister();
        }
        break;
    case 'logout':
        $authController->logout();
        break;
    case 'create':
        $clienteController->create();
        break;
    case 'store':
        $clienteController->store($_POST);
        break;
    case 'edit':
        $clienteController->edit($_GET['id']);
        break;
    case 'update':
        $clienteController->update($_POST);
        break;
    case 'delete':
        $clienteController->delete($_GET['id']);
        break;
    default:
        $clienteController->index();
        break;
}
?>