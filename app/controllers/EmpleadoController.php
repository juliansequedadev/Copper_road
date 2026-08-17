<?php

require_once 'app/models/Producto.php';
require_once 'app/models/Usuario.php';
require_once 'app/models/Venta.php';

class EmpleadoController {

    private $usuarioModel;
    private $productoModel;

    public function __construct(){
        if(!isset($_SESSION['user'])){
            header('Location: index.php');
            exit;
        }

        if($_SESSION['user']->rol_id != 2){
            die('Acceso no autorizado');
        }

        $this->usuarioModel = new Usuario();
        $this->productoModel = new Producto();
    }

    /* ======================
       DASHBOARD
    ====================== */

    public function dashboard(){
        require 'app/views/empleado/dashboard.php';
    }

    /* ======================
       PRODUCTOS
    ====================== */

    public function productos(){
        $productos = $this->productoModel->getAll();
        require 'app/views/empleado/productos.php';
    }

    public function crearProducto(){
        // Vista limpia, sin $producto
        require 'app/views/empleado/producto_form.php';
    }

    public function guardarProducto(){

        $imagen = 'default_product.png';

        if(isset($_FILES['imagen']) && $_FILES['imagen']['size'] > 0){
            $ruta = 'storage/uploads/products/';
            if(!is_dir($ruta)){
                mkdir($ruta, 0755, true);
            }
            $imagen = time().'_'.$_FILES['imagen']['name'];
            move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta.$imagen);
        }

        $data = [
            $_POST['codigo'],
            $_POST['nombre'],
            $_POST['descripcion'],
            $_POST['precio'],
            $_POST['stock'],
            $imagen
        ];

        $this->productoModel->create($data);

        header('Location: index.php?c=empleado&a=productos');
        exit;
    }

    public function editarProducto(){
        $id = $_GET['id'] ?? null;
        if(!$id) die('Producto no encontrado');

        $producto = $this->productoModel->getById($id);
        require 'app/views/empleado/producto_form.php';
    }

    public function actualizarProducto(){
        $id = $_POST['id'] ?? null;
        if(!$id) die('Producto no encontrado');

        $producto = $this->productoModel->getById($id);

        $imagen = $_POST['imagen_actual'] ?? $producto->imagen ?? 'default_product.png';

        if(isset($_FILES['imagen']) && $_FILES['imagen']['size'] > 0){
            $ruta = 'storage/uploads/products/';
            if(!is_dir($ruta)){
                mkdir($ruta, 0755, true);
            }
            $imagen = time().'_'.$_FILES['imagen']['name'];
            move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta.$imagen);
        }

        $data = [
            $_POST['codigo'],
            $_POST['nombre'],
            $_POST['descripcion'],
            $_POST['precio'],
            $_POST['stock'],
            $imagen,
            $id
        ];

        $this->productoModel->update($data);

        header('Location: index.php?c=empleado&a=productos');
        exit;
    }

    /* ======================
       USUARIOS
    ====================== */

    public function usuarios(){
        $usuarios = $this->usuarioModel->getAll(true);
        require 'app/views/empleado/usuarios_lista.php';
    }

    public function crearUsuario(){
        require 'app/views/empleado/usuario_form.php';
    }

    public function guardarUsuario(){

        $imagen = 'default_user.png';

        if(isset($_FILES['imagen']) && $_FILES['imagen']['size'] > 0){
            $ruta = 'storage/uploads/users/';
            if(!is_dir($ruta)){
                mkdir($ruta, 0755, true);
            }
            $imagen = time().'_'.$_FILES['imagen']['name'];
            move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta.$imagen);
        }

        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $data = [
            $_POST['nombre'],
            $_POST['apellido'],
            $_POST['email'],
            $_POST['sexo'],
            $_POST['fecha'],
            $_POST['telefono'],
            $_POST['direccion'],
            $password,
            $_POST['rol_id'],
            $imagen
        ];

        $this->usuarioModel->crearDesdeEmpleado($data);

        header('Location: index.php?c=empleado&a=usuarios');
        exit;
    }

    public function editarUsuario(){
        $id = $_GET['id'] ?? null;
        $usuario = $this->usuarioModel->getById($id);

        if($usuario->rol_id == 1){
            die('No tiene permisos para editar un administrador.');
        }

        require 'app/views/empleado/usuario_form.php';
    }

    public function actualizarUsuario(){
        $id = $_POST['id'] ?? null;
        $usuario = $this->usuarioModel->getById($id);

        if($usuario->rol_id == 1){
            die('No tiene permisos para editar un administrador.');
        }

        $imagen = $usuario->imagen ?: 'default_user.png';

        if(isset($_FILES['imagen']) && $_FILES['imagen']['size'] > 0){
            $ruta = 'storage/uploads/users/';
            if(!is_dir($ruta)){
                mkdir($ruta, 0755, true);
            }
            $imagen = time().'_'.$_FILES['imagen']['name'];
            move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta.$imagen);
        }

        $password = !empty($_POST['password'])
            ? password_hash($_POST['password'], PASSWORD_DEFAULT)
            : $usuario->password;

        $data = [
            $_POST['nombre'],
            $_POST['apellido'],
            $_POST['email'],
            $_POST['sexo'],
            $_POST['fecha'],
            $_POST['telefono'],
            $_POST['direccion'],
            $password,
            $_POST['rol_id'],
            $imagen,
            $id
        ];

        $this->usuarioModel->updateDesdeEmpleado($data);

        header('Location: index.php?c=empleado&a=usuarios');
        exit;
    }

    /* ======================
       REPORTES
    ====================== */

    public function reportes(){
        $productos = $this->productoModel->masVendidos();

        $ventaModel = new Venta();
        $ventas = $ventaModel->ventasPorDia();

        require 'app/views/empleado/reportes.php';
    }
}
