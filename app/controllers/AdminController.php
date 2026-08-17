<?php

require_once 'app/models/Factura.php';

class AdminController {

    private function validarAdmin(){
        if(!isset($_SESSION['user']) || $_SESSION['user']->rol_id != 1){
            header('Location: index.php');
            exit;
        }
    }

    /* =========================
       DASHBOARD
    ========================= */
    
    public function dashboard(){
        $this->validarAdmin();
        require 'app/views/admin/dashboard.php';
    }

    /* =========================
       FACTURAS
    ========================= */

    public function facturas(){
        $this->validarAdmin();

        $factura = new Factura();
        $facturas = $factura->getAll();

        require 'app/views/admin/facturas.php';
    }

    public function detalle(){
        $this->validarAdmin();

        if(!isset($_GET['id'])){
            header('Location: index.php?c=admin&a=facturas');
            exit;
        }

        $factura = new Factura();
        $facturaData = $factura->getFactura($_GET['id']);
        $detalles = $factura->getDetalle($_GET['id']);

        require 'app/views/admin/factura_detalle.php';
    }

    public function cambiarEstado(){
        $this->validarAdmin();

        if(!isset($_POST['id'], $_POST['estado'])){
            header('Location: index.php?c=admin&a=facturas');
            exit;
        }

        $factura = new Factura();
        $factura->updateEstado($_POST['id'], $_POST['estado']);

        header('Location: index.php?c=admin&a=facturas');
        exit;
    }
}
