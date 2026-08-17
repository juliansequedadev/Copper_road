<?php

class Producto{
    private $db;

    public function __construct(){
        $this->db = Database::connect();
    }


    /* ======================
       ADMIN / EMPLEADO
    ====================== */

    public function getAll(){
        return $this->db
            ->query("SELECT * FROM productos WHERE activo = 1 ORDER BY id DESC")
            ->fetchAll(PDO::FETCH_OBJ);
    }

    public function getById($id){
        $stmt = $this->db->prepare(
            "SELECT * FROM productos WHERE id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function create($data){
        $sql = "INSERT INTO productos
                (codigo,nombre,descripcion,precio,stock,imagen,activo)
                VALUES (?,?,?,?,?,?,1)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function update($data){
        $sql = "UPDATE productos 
                SET codigo = ?, nombre = ?, descripcion = ?, precio = ?, stock = ?, imagen = ?
                WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }


    // NO BORRA — DESACTIVA
    public function delete($id){
        $stmt = $this->db->prepare(
            "UPDATE productos SET activo = 0 WHERE id = ?"
        );
        return $stmt->execute([$id]);
    }


    /* ======================
       CATÁLOGO CLIENTE
    ====================== */

    public function catalogoOrdenado(){
        $sql = "
            SELECT 
                p.*,
                IFNULL(AVG(c.estrellas),0) AS rating,
                COUNT(c.id) AS total_votos,
                IFNULL(SUM(fd.cantidad),0) AS vendidos,
                (
                    SELECT COUNT(*)
                    FROM comentarios co
                    WHERE co.producto_id = p.id
                ) AS total_comentarios
            FROM productos p
            LEFT JOIN calificaciones c ON p.id = c.producto_id
            LEFT JOIN factura_detalle fd ON p.id = fd.producto_id
            WHERE p.activo = 1
            GROUP BY p.id
            ORDER BY rating DESC
        ";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_OBJ);
    }

    public function buscar($texto){
        $stmt = $this->db->prepare("
            SELECT 
                p.*,
                IFNULL(AVG(c.estrellas),0) AS rating,
                COUNT(c.id) AS total_votos,
                IFNULL(SUM(fd.cantidad),0) AS vendidos,
                (
                    SELECT COUNT(*)
                    FROM comentarios co
                    WHERE co.producto_id = p.id
                ) AS total_comentarios
            FROM productos p
            LEFT JOIN calificaciones c ON p.id = c.producto_id
            LEFT JOIN factura_detalle fd ON p.id = fd.producto_id
            WHERE p.nombre LIKE ?
            AND p.activo = 1
            GROUP BY p.id
            ORDER BY rating DESC
        ");
        $stmt->execute(["%$texto%"]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }


    public function masVendidos($limite = 10){
        $db = Database::connect();
        $sql = "SELECT p.nombre, SUM(d.cantidad) AS total
                FROM productos p
                INNER JOIN factura_detalle d ON p.id = d.producto_id
                GROUP BY p.id
                ORDER BY total DESC
                LIMIT $limite";
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}
