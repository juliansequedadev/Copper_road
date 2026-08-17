<?php

require_once __DIR__ . '/../config/database.php';

class Factura {

    private $db;

    public function __construct(){
        $this->db = Database::connect();
    }

    /* ========================
       CREAR FACTURA
    ======================== */

    public function crearFactura($codigo, $usuario_id, $total){
        $sql = "INSERT INTO facturas (codigo, usuario_id, total)
                VALUES (?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$codigo, $usuario_id, $total]);

        return $this->db->lastInsertId();
    }

    public function crearDetalle($factura_id, $producto_id, $nombre, $cantidad, $precio){
        $sql = "INSERT INTO factura_detalle
                (factura_id, producto_id, nombre_producto, cantidad, precio)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $factura_id,
            $producto_id,
            $nombre,
            $cantidad,
            $precio
        ]);
    }

    /* ========================
       HISTORIAL DE FACTURAS
    ======================== */

    public function getByUsuario($usuario_id){
        $stmt = $this->db->prepare(
            "SELECT * FROM facturas 
             WHERE usuario_id = ?
             ORDER BY creado DESC"
        );
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getFactura($id){
        $stmt = $this->db->prepare(
            "SELECT * FROM facturas WHERE id=?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function getDetalle($factura_id){
        $stmt = $this->db->prepare(
            "SELECT * FROM factura_detalle WHERE factura_id=?"
        );
        $stmt->execute([$factura_id]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getAll(){
        return $this->db->query(
            "SELECT f.*, u.email 
             FROM facturas f
             JOIN usuarios u ON u.id = f.usuario_id
             ORDER BY f.creado DESC"
        )->fetchAll(PDO::FETCH_OBJ);
    }

    public function updateEstado($id, $estado){
        $stmt = $this->db->prepare(
            "UPDATE facturas SET estado=? WHERE id=?"
        );
        $stmt->execute([$estado, $id]);
    }

    /* ========================
       STOCK
    ======================== */

    public function descontarStock($factura_id){
        $stmt = $this->db->prepare(
            "SELECT producto_id, cantidad 
             FROM factura_detalle 
             WHERE factura_id=?"
        );
        $stmt->execute([$factura_id]);

        $items = $stmt->fetchAll(PDO::FETCH_OBJ);

        foreach($items as $i){
            $update = $this->db->prepare(
                "UPDATE productos 
                 SET stock = stock - ?
                 WHERE id = ? AND stock >= ?"
            );
            $update->execute([
                $i->cantidad,
                $i->producto_id,
                $i->cantidad
            ]);
        }
    }
}
