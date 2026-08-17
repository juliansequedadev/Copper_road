<?php
class Venta {
    private $db;

    public function __construct(){
        $this->db = Database::connect();
    }

    // Devuelve ventas por día usando facturas confirmadas
    public function ventasPorDia(){
        $stmt = $this->db->prepare("
            SELECT DATE(f.creado) AS fecha, SUM(f.total) AS total
            FROM facturas f
            WHERE f.estado = 'confirmada'
            GROUP BY DATE(f.creado)
            ORDER BY DATE(f.creado) ASC
        ");
        $stmt->execute();
        return $stmt;
    }
}
