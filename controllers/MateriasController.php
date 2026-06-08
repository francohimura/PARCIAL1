<?php


require_once 'models/Materia.php';
require_once 'models/Docente.php'; 

class MateriasController {
    private $modeloMateria;
    private $modeloDocente;

    public function __construct() {
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: index.php?controlador=auth&accion=login");
            exit();
        }
        $this->modeloMateria = new Materia();
        $this->modeloDocente = new Docente();
    }

    public function listar() {
        $materias = $this->modeloMateria->listar();
        $docentes = $this->modeloDocente->listar(); 
        
        $materiaEditar = null;
        if (isset($_GET['id_editar'])) {
            $materiaEditar = $this->modeloMateria->obtenerPorId($_GET['id_editar']);
        }

        require_once 'views/materias.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? $_POST['id'] : '';
            $nombre_materia = trim($_POST['nombre_materia']);
            $codigo = trim($_POST['codigo']);
            $id_docente = $_POST['id_docente'];

            if (!empty($nombre_materia) && !empty($codigo)) {
                if (empty($id)) {
                    $this->modeloMateria->insertar($nombre_materia, $codigo, $id_docente);
                } else {
                    $this->modeloMateria->actualizar($id, $nombre_materia, $codigo, $id_docente);
                }
            }
        }
        header("Location: index.php?controlador=materias&accion=listar");
        exit();
    }

    public function eliminar() {
        if (isset($_GET['id'])) {
            $this->modeloMateria->eliminar($_GET['id']);
        }
        header("Location: index.php?controlador=materias&accion=listar");
        exit();
    }
}
?>