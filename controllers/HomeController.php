<?php

class HomeController {

    
    public function index() {
        
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: index.php?controlador=auth&accion=login");
            exit();
        }

        
        require_once 'views/home.php';
    }
}
?>