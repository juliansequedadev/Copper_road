<?php

class GraficaController {

    public function ventas(){

        // Validar administrador
        if(!isset($_SESSION['user']) || $_SESSION['user']->rol_id != 1){
            header('Location: index.php');
            exit;
        }

        $db = Database::connect();

        $stmt = $db->query(
            "SELECT DATE(creado) AS fecha, SUM(total) AS total
             FROM facturas
             WHERE estado = 'confirmada'
             GROUP BY DATE(creado)
             ORDER BY fecha ASC"
        );

        // PDO -> fetchAll
        $resultados = $stmt->fetchAll(PDO::FETCH_OBJ);

        $fechas = [];
        $totales = [];

        foreach($resultados as $r){
            $fechas[]  = $r->fecha;
            $totales[] = $r->total;
        }

        require 'app/views/admin/grafica_ventas.php';
    }
}
