<?php
class Controller{

    public $model;
    public $view;

    public function __construct(){
        $this->model = "models/usuario.php";
        $this->view = "views/usuario/lista.php";
        require_once $this->model;

        $conexion =  Usuario::connect();
    }
    
    public function index(): void{
        $usuarios = usuario::consultarTodo();
        require_once $this->view;
    }

    public function guardar(){
        $nuevoUsuario = new Usuario(null, $_POST['nombre'], $_POST['correo'], $_POST['rol'], $_POST['telefono']);
        
        $nuevoUsuario->insertar();
    }
    

}       