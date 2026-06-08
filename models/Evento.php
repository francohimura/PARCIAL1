<?php


class Evento {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    
    public function listar() {
        $sql = "SELECT * FROM calendario_eventos ORDER BY fecha_evento ASC, hora_evento ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM calendario_eventos WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insertar($titulo, $descripcion, $fecha_evento, $hora_evento, $tipo_evento) {
        $sql = "INSERT INTO calendario_eventos (titulo, descripcion, fecha_evento, hora_evento, tipo_evento) 
                VALUES (:titulo, :descripcion, :fecha_evento, :hora_evento, :tipo_evento)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':fecha_evento', $fecha_evento);
        // Si no se pone hora, se guarda como NULL
        $hora = !empty($hora_evento) ? $hora_evento : null;
        $stmt->bindParam(':hora_evento', $hora);
        $stmt->bindParam(':tipo_evento', $tipo_evento);
        return $stmt->execute();
    }

    public function actualizar($id, $titulo, $descripcion, $fecha_evento, $hora_evento, $tipo_evento) {
        $sql = "UPDATE calendario_eventos SET titulo = :titulo, descripcion = :descripcion, 
                fecha_evento = :fecha_evento, hora_evento = :hora_evento, tipo_evento = :tipo_evento 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':fecha_evento', $fecha_evento);
        $hora = !empty($hora_evento) ? $hora_evento : null;
        $stmt->bindParam(':hora_evento', $hora);
        $stmt->bindParam(':tipo_evento', $tipo_evento);
        return $stmt->execute();
    }

    public function eliminar($id) {
        $sql = "DELETE FROM calendario_eventos WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>