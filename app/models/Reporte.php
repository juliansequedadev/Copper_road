<?php

class Reporte{
private $db;
public function __construct(){
$this->db = Database::connect();
}


public function crear($usuario,$mensaje){
$stmt = $this->db->prepare("INSERT INTO reportes(usuario_id,mensaje) VALUES(?,?)");
return $stmt->execute([$usuario,$mensaje]);
}


public function listar(){
return $this->db->query("SELECT r.*, u.nombre, u.apellido FROM reportes r JOIN usuarios u ON u.id=r.usuario_id ORDER BY creado DESC")
->fetchAll(PDO::FETCH_OBJ);
}
}