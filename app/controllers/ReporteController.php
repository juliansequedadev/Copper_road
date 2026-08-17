<?php

require_once 'app/models/Producto.php';
require_once 'app/models/Factura.php';

class ReporteController {

    public function index(){
        if($_SESSION['user']->rol_id != 1){
            header('Location: index.php');
            exit;
        }

        // Mostrar 10 productos más vendidos
        $productos = (new Producto())->masVendidos(10);

        // Ventas por día
        $ventas = Database::connect()->query(
            "SELECT DATE(creado) AS fecha, SUM(total) AS total
             FROM facturas
             WHERE estado='confirmada'
             GROUP BY DATE(creado)"
        );

        require 'app/views/admin/reportes.php';
    }
}
