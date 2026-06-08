<?php


session_start();
require_once 'config/Database.php';


$controlador = isset($_GET['controlador']) ? $_GET['controlador'] : 'home';
$accion = isset($_GET['accion']) ? $_GET['accion'] : 'index';


if (!isset($_SESSION['usuario_id']) && $controlador !== 'auth') {
    
    $controlador = 'auth';
    $accion = 'login';
}


$nombreController = ucfirst($controlador) . "Controller"; 
$archivoController = "controllers/" . $nombreController . ".php";


if (file_exists($archivoController)) {
    require_once $archivoController;
    $objetoController = new $nombreController();
    
    if (method_exists($objetoController, $accion)) {
        $objetoController->$accion();
    } else {
        die("La acción [ $accion ] no existe en el controlador $nombreController.");
    }
} else {
    die("El controlador [ $nombreController ] no existe en la carpeta controllers.");
}
?>