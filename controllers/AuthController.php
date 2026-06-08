<?php

require_once 'models/Usuario.php';

class AuthController {

    
    public function login() {
        $error = "";

        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['usuario']);
            $password = trim($_POST['password']);

            if (!empty($username) && !empty($password)) {
                $modeloUsuario = new Usuario();
                $usuarioValido = $modeloUsuario->verificarCredenciales($username, $password);

                if ($usuarioValido) {
                    
                    $_SESSION['usuario_id'] = $usuarioValido['id'];
                    $_SESSION['usuario_nombre'] = $usuarioValido['nombre_completo'];
                    $_SESSION['usuario_login'] = $usuarioValido['usuario'];

                    
                    header("Location: index.php?controlador=home&accion=index");
                    exit();
                } else {
                    $error = "Usuario o contraseña incorrectos.";
                }
            } else {
                $error = "Por favor, complete todos los campos.";
            }
        }

        
        require_once 'views/login.php';
    }

    
    public function logout() {
       
        $_SESSION = array();
        session_destroy();
        
        header("Location: index.php?controlador=auth&accion=login");
        exit();
    }
}
?>