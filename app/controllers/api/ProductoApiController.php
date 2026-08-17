<?php

require_once 'app/models/Producto.php';

class ProductoApiController {

    public function index(){
        header('Content-Type: application/json');

        $productos = (new Producto())->getAll();
        echo json_encode($productos);
    }

    public function show(){
        header('Content-Type: application/json');

        if(!isset($_GET['id'])){
            http_response_code(400);
            echo json_encode(['error'=>'ID requerido']);
            return;
        }

        $producto = (new Producto())->getById($_GET['id']);
        echo json_encode($producto);
    }
}
