<?php

require_once 'app/models/Producto.php';
require_once 'app/models/Factura.php';

class FacturaController {

    /* ========================
       CHECKOUT
    ======================== */
    
    public function checkout(){
        if(!isset($_SESSION['user']) || empty($_SESSION['carrito'])){
            header('Location: index.php');
            exit;
        }

        $productoModel = new Producto();
        $productos = [];
        $total = 0;

        foreach($_SESSION['carrito'] as $id => $cantidad){
            $producto = $productoModel->getById($id);
            if($producto){
                $producto->cantidad = $cantidad;
                $producto->subtotal = $producto->precio * $cantidad;
                $total += $producto->subtotal;
                $productos[] = $producto;
            }
        }

        require 'app/views/cliente/checkout.php';
    }

    /* ========================
       CONFIRMAR COMPRA
    ======================== */

    public function confirmar(){
        if(!isset($_SESSION['user']) || empty($_SESSION['carrito'])){
            header('Location: index.php');
            exit;
        }

        $facturaModel  = new Factura();
        $productoModel = new Producto();

        $usuario_id = $_SESSION['user']->id;
        $codigo = time(); // código único simple
        $total = 0;

        // Calcular total
        foreach($_SESSION['carrito'] as $id => $cantidad){
            $producto = $productoModel->getById($id);
            if($producto){
                $total += $producto->precio * $cantidad;
            }
        }

        // Crear factura
        $factura_id = $facturaModel->crearFactura(
            $codigo,
            $usuario_id,
            $total
        );

        // Crear detalle de factura
        foreach($_SESSION['carrito'] as $id => $cantidad){
            $producto = $productoModel->getById($id);
            if($producto){
                $facturaModel->crearDetalle(
                    $factura_id,
                    $producto->id,
                    $producto->nombre,
                    $cantidad,
                    $producto->precio
                );
            }
        }

        // 🔥 DESCONTAR STOCK (FASE 7)
        $facturaModel->descontarStock($factura_id);

        // Vaciar carrito
        unset($_SESSION['carrito']);

        header('Location: index.php?c=factura&a=misFacturas');
        exit;
    }

    /* ========================
       HISTORIAL DE FACTURAS
    ======================== */

    public function misFacturas(){
        if(!isset($_SESSION['user'])){
            header('Location: index.php');
            exit;
        }

        $facturaModel = new Factura();
        $facturas = $facturaModel->getByUsuario($_SESSION['user']->id);

        require 'app/views/cliente/facturas.php';
    }

    public function detalle(){
        if(!isset($_GET['id'])){
            header('Location: index.php');
            exit;
        }

        $facturaModel = new Factura();

        $factura  = $facturaModel->getFactura($_GET['id']);
        $detalles = $facturaModel->getDetalle($_GET['id']);

        require 'app/views/cliente/factura_detalle.php';
    }
}
