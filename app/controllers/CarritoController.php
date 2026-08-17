<?php

require_once 'app/models/Producto.php';

class CarritoController {

    public function agregar(){
        if(!isset($_GET['id'])){
            header('Location: index.php?c=producto&a=catalogo');
            exit;
        }

        $id = (int) $_GET['id'];

        if(!isset($_SESSION['carrito'])){
            $_SESSION['carrito'] = [];
        }

        if(isset($_SESSION['carrito'][$id])){
            $_SESSION['carrito'][$id]++;
        }else{
            $_SESSION['carrito'][$id] = 1;
        }

        header('Location: index.php?c=producto&a=catalogo');
        exit;
    }

    public function ver(){
        $productos = [];

        if(isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])){
            $productoModel = new Producto();

            foreach($_SESSION['carrito'] as $id => $cantidad){
                $producto = $productoModel->getById($id);

                if($producto){
                    $producto->cantidad = $cantidad;
                    $producto->subtotal = $producto->precio * $cantidad;
                    $productos[] = $producto;
                }
            }
        }

        require 'app/views/cliente/carrito.php';
    }

    public function eliminar(){
        if(isset($_GET['id']) && isset($_SESSION['carrito'])){
            $id = (int) $_GET['id'];
            unset($_SESSION['carrito'][$id]);
        }

        header('Location: index.php?c=carrito&a=ver');
        exit;
    }

    public function vaciar(){
        unset($_SESSION['carrito']);
        header('Location: index.php?c=carrito&a=ver');
        exit;
    }
}
