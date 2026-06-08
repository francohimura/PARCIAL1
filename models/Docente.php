<?php


class Docente {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    
    public function listar() {
        $sql = "SELECT * FROM docentes ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function obtenerPorId($id) {
        $sql = "SELECT * FROM docentes WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    
    public function insertar($nombre, $apellido, $legajo, $email, $telefono) {
        $sql = "INSERT INTO docentes (nombre, apellido, legajo, email, telefono) 
                VALUES (:nombre, :apellido, :legajo, :email, :telefono)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':apellido', $apellido);
        $stmt->bindParam(':legajo', $legajo);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':telefono', $telefono);
        return $stmt->execute();
    }

    
    public function actualizar($id, $nombre, $apellido, $legajo, $email, $telefono) {
        $sql = "UPDATE docentes SET nombre = :nombre, apellido = :apellido, legajo = :legajo, 
                email = :email, telefono = :telefono WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':apellido', $apellido);
        $stmt->bindParam(':legajo', $legajo);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':telefono', $telefono);
        return $stmt->execute();
    }

    
    public function eliminar($id) {
        $sql = "DELETE FROM docentes WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>