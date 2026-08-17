<?php

class Carrito{
private $db;
public function __construct(){
$this->db = Database::connect();
}


public function obtenerOCrear($usuario_id){
$stmt = $this->db->prepare("SELECT * FROM carritos WHERE usuario_id=?");
$stmt->execute([$usuario_id]);
$carrito = $stmt->fetch(PDO::FETCH_OBJ);
if($carrito) return $carrito;


$stmt = $this->db->prepare("INSERT INTO carritos(usuario_id) VALUES(?)");
$stmt->execute([$usuario_id]);
return $this->obtenerOCrear($usuario_id);
}


public function agregar($carrito_id,$producto_id,$cantidad){
$stmt = $this->db->prepare("SELECT * FROM carrito_detalle WHERE carrito_id=? AND producto_id=?");
$stmt->execute([$carrito_id,$producto_id]);
if($row=$stmt->fetch()){
$upd = $this->db->prepare("UPDATE carrito_detalle SET cantidad=cantidad+? WHERE id=?");
return $upd->execute([$cantidad,$row['id']]);
}
$stmt = $this->db->prepare("INSERT INTO carrito_detalle(carrito_id,producto_id,cantidad) VALUES(?,?,?)");
return $stmt->execute([$carrito_id,$producto_id,$cantidad]);
}


public function items($carrito_id){
$sql = "SELECT cd.*, p.nombre, p.precio FROM carrito_detalle cd
JOIN productos p ON p.id=cd.producto_id
WHERE cd.carrito_id=?";
$stmt = $this->db->prepare($sql);
$stmt->execute([$carrito_id]);
return $stmt->fetchAll(PDO::FETCH_OBJ);
}


public function vaciar($carrito_id){
$stmt = $this->db->prepare("DELETE FROM carrito_detalle WHERE carrito_id=?");
return $stmt->execute([$carrito_id]);
}
}