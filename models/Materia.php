<?php
// models/Materia.php

class Materia {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    
    public function listar() {
        $sql = "SELECT m.*, d.nombre AS doc_nombre, d.apellido AS doc_apellido 
                FROM materias m 
                LEFT JOIN docentes d ON m.id_docente = d.id 
                ORDER BY m.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM materias WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insertar($nombre_materia, $codigo, $id_docente) {
        $sql = "INSERT INTO materias (nombre_materia, codigo, id_docente) 
                VALUES (:nombre_materia, :codigo, :id_docente)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':nombre_materia', $nombre_materia);
        $stmt->bindParam(':codigo', $codigo);
        // Si no se selecciona docente, se guarda como NULL
        $docente = !empty($id_docente) ? $id_docente : null;
        $stmt->bindParam(':id_docente', $docente);
        return $stmt->execute();
    }

    public function actualizar($id, $nombre_materia, $codigo, $id_docente) {
        $sql = "UPDATE materias SET nombre_materia = :nombre_materia, codigo = :codigo, 
                id_docente = :id_docente WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':nombre_materia', $nombre_materia);
        $stmt->bindParam(':codigo', $codigo);
        $docente = !empty($id_docente) ? $id_docente : null;
        $stmt->bindParam(':id_docente', $docente);
        return $stmt->execute();
    }

    public function eliminar($id) {
        $sql = "DELETE FROM materias WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>