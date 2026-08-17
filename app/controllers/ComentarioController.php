<?php

require_once 'app/models/Comentario.php';

class ComentarioController {

    /* =========================
       FORMULARIO CREAR COMENTARIO
    ========================= */

    public function crear(){
        if(!isset($_SESSION['user'])){
            header('Location: index.php?c=usuario&a=login');
            exit;
        }

        $producto_id = $_GET['id'] ?? null;

        if(!$producto_id){
            header('Location: index.php?c=producto&a=catalogo');
            exit;
        }

        require 'app/views/comentario/crear.php';
    }

    /* =========================
       GUARDAR COMENTARIO
    ========================= */

    public function guardar(){
        if(!isset($_SESSION['user'])){
            header('Location: index.php?c=usuario&a=login');
            exit;
        }

        if(empty($_POST['comentario'])){
            header('Location: index.php?c=producto&a=catalogo');
            exit;
        }

        $data = [
            $_SESSION['user']->id,
            $_POST['producto_id'],
            trim($_POST['comentario'])
        ];

        (new Comentario())->guardar($data);

        header('Location: index.php?c=comentario&a=ver&id='.$_POST['producto_id']);
    }

    /* =========================
       VER COMENTARIOS
    ========================= */

    public function ver(){
        $producto_id = $_GET['id'] ?? null;

        if(!$producto_id){
            header('Location: index.php?c=producto&a=catalogo');
            exit;
        }

        $comentarios = (new Comentario())->getByProducto($producto_id);

        require 'app/views/comentario/ver.php';
    }

    public function editar(){
        if(!isset($_SESSION['user'])){
            header('Location: index.php');
            exit;
        }

        $id = $_GET['id'] ?? null;

        if(!$id){
            header('Location: index.php');
            exit;
        }

        $comentarioModel = new Comentario();
        $comentario = $comentarioModel->getById($id);

        // 🔒 Validación de propiedad
        if(!$comentario || $comentario->usuario_id != $_SESSION['user']->id){
            header('Location: index.php');
            exit;
        }

        require 'app/views/comentario/editar.php';
    }

    public function actualizar(){
        if(!isset($_SESSION['user'])){
            header('Location: index.php');
            exit;
        }

        if(empty($_POST['comentario']) || empty($_POST['id'])){
            header('Location: index.php');
            exit;
        }

        (new Comentario())->actualizar(
            trim($_POST['comentario']),
            $_POST['id'],
            $_SESSION['user']->id
        );

        header(
            'Location: index.php?c=comentario&a=ver&id=' . $_POST['producto_id']
        );
        exit;
    }

    public function eliminar(){
        if(!isset($_SESSION['user'])){
            header('Location: index.php');
            exit;
        }

        $id = $_GET['id'] ?? null;
        $producto_id = $_GET['producto'] ?? null;

        if(!$id || !$producto_id){
            header('Location: index.php');
            exit;
        }

        (new Comentario())->eliminar(
            $id,
            $_SESSION['user']->id
        );

        header(
            'Location: index.php?c=comentario&a=ver&id=' . $producto_id
        );
        exit;
    }
}
