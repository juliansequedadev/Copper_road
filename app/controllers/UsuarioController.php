<?php
require_once 'app/models/Usuario.php';

class UsuarioController {
    private $usuario;

    public function __construct(){
        $this->usuario = new Usuario();
    }

    public function index(){
        if($_SESSION['user']->rol_id != 1){
            header('Location: index.php');
            exit;
        }

        $usuarios = $this->usuario->getAll(); // Todos los usuarios, incluidos admins
        require 'app/views/usuarios/lista.php';
    }

    public function crear(){
        if($_SESSION['user']->rol_id != 1){
            header('Location: index.php');
            exit;
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $nombre = $_POST['nombre'];
            $apellido = $_POST['apellido'];
            $email = $_POST['email'];
            $sexo = $_POST['sexo'];
            $fecha_nacimiento = $_POST['fecha_nacimiento'];
            $telefono = $_POST['telefono'];
            $direccion = $_POST['direccion'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $rol_id = $_POST['rol_id'];

            $imagen = null;
            if(isset($_FILES['imagen']) && $_FILES['imagen']['size'] > 0){
                $ruta = 'storage/uploads/users/';
                if(!is_dir($ruta)) mkdir($ruta, 0755, true);
                $imagen = time().'_'.$_FILES['imagen']['name'];
                move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta.$imagen);
            }

            $data = [$nombre,$apellido,$email,$sexo,$fecha_nacimiento,$telefono,$direccion,$password,$rol_id,$imagen];
            $this->usuario->crearDesdeAdmin($data);
            header('Location: index.php?c=usuario&a=index');
            exit;
        }

        require 'app/views/usuarios/crear.php';
    }

    public function editar(){
        if($_SESSION['user']->rol_id != 1){
            header('Location: index.php');
            exit;
        }

        $id = $_GET['id'] ?? null;
        $usuario = $this->usuario->getById($id);

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $nombre = $_POST['nombre'];
            $apellido = $_POST['apellido'];
            $email = $_POST['email'];
            $sexo = $_POST['sexo'];
            $fecha_nacimiento = $_POST['fecha_nacimiento'];
            $telefono = $_POST['telefono'];
            $direccion = $_POST['direccion'];
            $rol_id = $_POST['rol_id'];

            // Contraseña
            $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : $usuario->password;

            // Imagen
            $imagen = $usuario->imagen;
            if(isset($_FILES['imagen']) && $_FILES['imagen']['size'] > 0){
                $ruta = 'storage/uploads/users/';
                if(!is_dir($ruta)) mkdir($ruta, 0755, true);
                $imagen = time().'_'.$_FILES['imagen']['name'];
                move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta.$imagen);
            }

            // ⚡ Ahora incluimos password en la posición correcta
            $data = [$nombre,$apellido,$email,$sexo,$fecha_nacimiento,$telefono,$direccion,$password,$rol_id,$imagen,$id];

            $this->usuario->updateDesdeAdmin($data);
            header('Location: index.php?c=usuario&a=index');
            exit;
        }

        require 'app/views/usuarios/editar.php';
    }

    public function eliminar(){
        if($_SESSION['user']->rol_id != 1){
            header('Location: index.php');
            exit;
        }

        $id = $_GET['id'] ?? null;
        if($id) $this->usuario->delete($id);
        header('Location: index.php?c=usuario&a=index');
        exit;
    }
}
