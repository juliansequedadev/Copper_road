<?php

class Calificacion {
    private $db;

    public function __construct(){
        $this->db = Database::connect();
    }

    /* =========================
       GUARDAR / ACTUALIZAR
    ========================= */
    
    public function guardar($data){
        $stmt = $this->db->prepare(
            "INSERT INTO calificaciones (usuario_id, producto_id, estrellas)
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE estrellas = VALUES(estrellas)"
        );

        return $stmt->execute($data);
    }

    /* =========================
       PROMEDIO
    ========================= */

    public function promedio($producto_id){
        $stmt = $this->db->prepare(
            "SELECT IFNULL(AVG(estrellas),0) promedio
             FROM calificaciones
             WHERE producto_id = ?"
        );
        $stmt->execute([$producto_id]);
        return $stmt->fetch(PDO::FETCH_OBJ)->promedio;
    }

    /* =========================
       TOTAL VOTOS
    ========================= */

    public function totalVotos($producto_id){
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) total
             FROM calificaciones
             WHERE producto_id = ?"
        );
        $stmt->execute([$producto_id]);
        return $stmt->fetch(PDO::FETCH_OBJ)->total;
    }
}
