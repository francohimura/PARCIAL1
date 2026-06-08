<?php

class Usuario {
    private $db;

    public function __construct() {
        
        $this->db = Database::conectar();
    }

    
  public function verificarCredenciales($username, $password) {
    try {
        
        $sql = "SELECT * FROM usuarios WHERE usuario = :usuario AND password = :password LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':usuario', $username, PDO::PARAM_STR);
        $stmt->bindParam(':password', $password, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Error al verificar usuario: " . $e->getMessage());
    }
 }
}
?>