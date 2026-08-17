<?php
session_start();


require_once 'app/config/config.php';
require_once 'app/config/database.php';


$controller = $_GET['c'] ?? 'auth';
$action = $_GET['a'] ?? 'login';


$controllerName = ucfirst($controller).'Controller';
$controllerFile = "app/controllers/$controllerName.php";


if(!file_exists($controllerFile)){
die('Controlador no encontrado');
}


require_once $controllerFile;
$obj = new $controllerName();


if(!method_exists($obj, $action)){
die('Acción no válida');
}


$obj->$action();