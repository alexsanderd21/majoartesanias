<?php
require_once __DIR__ . '/../models/Cliente.php';

class ClienteController {
    private $model;

    public function __construct($con) {
        $this->model = new Cliente($con);
    }

    public function index() {
        $clientes = $this->model->all();
        include __DIR__ . '/../views/cliente/index.php';
    }

    public function create() {
        $row = null;
        include __DIR__ . '/../views/cliente/form.php';
    }

    public function store($data) {
        try {
            $this->model->insert($data);
            header('Location: index.php?success=1');
        } catch (Exception $e) {
            header('Location: index.php?error=' . urlencode($e->getMessage()));
        }
        exit();
    }

    public function edit($id) {
        $cliente = $this->model->find($id);
        $row = mysqli_fetch_assoc($cliente);
        include __DIR__ . '/../views/cliente/form.php';
    }

    public function update($data) {
        $this->model->update($data);
        header('Location: index.php');
        exit();
    }

    public function delete($id) {
        $this->model->delete($id);
        header('Location: index.php');
        exit();
    }
}
?>