<?php

class Comentario {

    private $db;

    public function __construct(){
        $this->db = Database::connect();
    }

    /* =========================
       GUARDAR COMENTARIO
    ========================= */

    public function guardar($data){
        $stmt = $this->db->prepare(
            "INSERT INTO comentarios (usuario_id, producto_id, comentario, fecha)
             VALUES (?, ?, ?, NOW())"
        );
        return $stmt->execute($data);
    }

    /* =========================
       OBTENER COMENTARIOS POR PRODUCTO
    ========================= */

    public function getByProducto($producto_id){
        $stmt = $this->db->prepare("
            SELECT 
                c.*,
                u.nombre,
                u.apellido,
                u.imagen
            FROM comentarios c
            INNER JOIN usuarios u ON u.id = c.usuario_id
            WHERE c.producto_id = ?
            AND c.estado = 1
            ORDER BY c.fecha DESC
        ");
        $stmt->execute([$producto_id]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getById($id){
        $stmt = $this->db->prepare(
            "SELECT * FROM comentarios WHERE id = ? AND estado = 1"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function actualizar($comentario, $id, $usuario_id){
        $stmt = $this->db->prepare(
            "UPDATE comentarios 
            SET comentario = ?
            WHERE id = ? AND usuario_id = ?"
        );
        return $stmt->execute([$comentario, $id, $usuario_id]);
    }

    public function eliminar($id, $usuario_id){
        $stmt = $this->db->prepare(
            "UPDATE comentarios 
            SET estado = 0
            WHERE id = ? AND usuario_id = ?"
        );
        return $stmt->execute([$id, $usuario_id]);
    }
}
