<?php

require_once 'models/Evento.php';

class CalendarioController {
    private $modelo;

    public function __construct() {
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: index.php?controlador=auth&accion=login");
            exit();
        }
        $this->modelo = new Evento();
    }

    public function listar() {
        $eventos = $this->modelo->listar();
        
        $eventoEditar = null;
        if (isset($_GET['id_editar'])) {
            $eventoEditar = $this->modelo->obtenerPorId($_GET['id_editar']);
        }

        require_once 'views/calendario.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? $_POST['id'] : '';
            $titulo = trim($_POST['titulo']);
            $descripcion = trim($_POST['descripcion']);
            $fecha_evento = $_POST['fecha_evento'];
            $hora_evento = $_POST['hora_evento'];
            $tipo_evento = $_POST['tipo_evento'];

            if (!empty($titulo) && !empty($fecha_evento)) {
                if (empty($id)) {
                    $this->modelo->insertar($titulo, $descripcion, $fecha_evento, $hora_evento, $tipo_evento);
                } else {
                    $this->modelo->actualizar($id, $titulo, $descripcion, $fecha_evento, $hora_evento, $tipo_evento);
                }
            }
        }
        header("Location: index.php?controlador=calendario&accion=listar");
        exit();
    }

    public function eliminar() {
        if (isset($_GET['id'])) {
            $this->modelo->eliminar($_GET['id']);
        }
        header("Location: index.php?controlador=calendario&accion=listar");
        exit();
    }
}
?>