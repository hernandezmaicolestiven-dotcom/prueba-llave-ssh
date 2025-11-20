<?php
class UsuarioController{

    public $model;
    public $view;

    public function __construct(){
        $this->model = "models/usuario.php";
        $this->view = "views/usuario/lista.php";
        require_once $this->model;

        $conexion =  Usuario::connect();
    }
    
    public function inicio(): void{
        $usuarios = usuario::consultarTodo();
        require_once $this->view;
    }

    public function guardar(){
        $nuevoUsuario = new Usuario(null, $_POST['nombre'], $_POST['correo'], $_POST['rol'], $_POST['telefono']);
        
        $nuevoUsuario->insertar();
    }
    

}       