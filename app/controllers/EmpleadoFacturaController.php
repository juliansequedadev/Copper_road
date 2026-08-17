<?php
require_once 'app/models/Factura.php';

class EmpleadoFacturaController {

    public function listarFacturas() {
        if(!isset($_SESSION['user']) || $_SESSION['user']->rol_id != 2){
            header('Location: index.php');
            exit;
        }

        $facturaModel = new Factura();
        $facturas = $facturaModel->getAll(); // Obtener todas las facturas
        require 'app/views/empleado/facturas.php';
    }

    public function detalle() {
        if(!isset($_SESSION['user']) || $_SESSION['user']->rol_id != 2){
            header('Location: index.php');
            exit;
        }

        if(!isset($_GET['id'])){
            header('Location: index.php?c=EmpleadoFactura&a=listarFacturas');
            exit;
        }

        $facturaModel = new Factura();
        $facturaData = $facturaModel->getFactura($_GET['id']);
        $detalles = $facturaModel->getDetalle($_GET['id']);

        require 'app/views/empleado/factura_detalle.php';
    }

    public function cambiarEstado() {
        if(!isset($_SESSION['user']) || $_SESSION['user']->rol_id != 2){
            header('Location: index.php');
            exit;
        }

        if(isset($_POST['id'], $_POST['estado'])){
            $facturaModel = new Factura();
            $facturaModel->updateEstado($_POST['id'], $_POST['estado']);
        }

        header('Location: index.php?c=EmpleadoFactura&a=listarFacturas');
        exit;
    }
}
