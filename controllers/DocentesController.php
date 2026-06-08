<?php


require_once 'models/Docente.php';

class DocentesController {
    private $modelo;

    public function __construct() {

        // si no esta logueado afuera
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: index.php?controlador=auth&accion=login");
            exit();
        }
        $this->modelo = new Docente();
    }

    
    public function listar() {
        $docentes = $this->modelo->listar();
        
        
        $docenteEditar = null;
        if (isset($_GET['id_editar'])) {
            $docenteEditar = $this->modelo->obtenerPorId($_GET['id_editar']);
        }

        require_once 'views/docentes.php';
    }

    
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? $_POST['id'] : '';
            $nombre = trim($_POST['nombre']);
            $apellido = trim($_POST['apellido']);
            $legajo = trim($_POST['legajo']);
            $email = trim($_POST['email']);
            $telefono = trim($_POST['telefono']);

            if (!empty($nombre) && !empty($apellido) && !empty($legajo)) {
                if (empty($id)) {
                    // Si el ID está vacío, es un Alta
                    $this->modelo->insertar($nombre, $apellido, $legajo, $email, $telefono);
                } else {
                    // Si viene un ID, es una Modificación
                    $this->modelo->actualizar($id, $nombre, $apellido, $legajo, $email, $telefono);
                }
            }
        }
        
        header("Location: index.php?controlador=docentes&accion=listar");
        exit();
    }

    
    public function eliminar() {
        if (isset($_GET['id'])) {
            $this->modelo->eliminar($_GET['id']);
        }
        header("Location: index.php?controlador=docentes&accion=listar");
        exit();
    }
}
?>