<?php
require_once __DIR__ . '/../models/Alumno.php';

class AlumnoController {
    private $model;

    public function __construct() {
        $this->model = new Alumno();
    }

    public function index() {
        $alumnos = $this->model->getAll();
        require __DIR__ . '/../views/index.php';
    }

    public function create() {
        require __DIR__ . '/../views/create.php';
    }

    public function store() {
        if ( isset($_POST['guardar'])) {
            $nombre = $_POST['nombre'] ?? '';
            $nocontrol = $_POST['nocontrol'] ?? '';

            $resultado = $this->model->create($nombre, $nocontrol);

            if ($resultado['success']) {
                header('Location: index.php');
                exit;
            } else {
                $error = $resultado['message'];
                require __DIR__ . '/../views/create.php';
            }
        }
    }

    public function edit() {
        $id = $_GET['id'];
        
        if (!$id) {
            header('Location: index.php');
            exit;
        }

        $alumno = $this->model->getById($id);
        
        if (!$alumno) {
            header('Location: index.php');
            exit;
        }

        require __DIR__ . '/../views/edit.php';
    }

    public function update() {
        if (isset($_POST['actualizar'])) {
            $id = $_POST['id'];
            $nombre = $_POST['nombre'] ?? '';
            $nocontrol = $_POST['nocontrol'] ?? '';

            if (!$id) {
                header('Location: index.php');
                exit;
            }

            $resultado = $this->model->update($id, $nombre, $nocontrol);

            if ($resultado['success']) {
                header('Location: index.php');
                exit;
            } else {
                $error = $resultado['message'];
                $alumno = $this->model->getById($id);
                require __DIR__ . '/../views/edit.php';
            }
        }
    }

    public function delete() {
        if (isset($_POST['id'])) {
            $id = $_POST['id'];
            $resultado = $this->model->delete($id);

            header('Content-Type: application/json');
            echo json_encode($resultado);
            exit;
        }
    }
}
?>
