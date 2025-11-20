<?php
//var_dump($_GET['controlador']);

if (!isset($_GET['c'])){
    require_once "controllers/inicio.controller.php";
    $controlador = new inicioController();
    call_user_func(array($controlador, 'inicio'));
}else{
    $controlador = $_GET['c'];
    require_once "controllers/$controlador.controller.php";   
    $controlador = ucwords($controlador)."Controller";
    $controlador = new $controlador;
    $accion = isset($_GET['a']) ? $_GET['a'] : 'inicio';
    call_user_func(array($controlador, $accion));
}