<?php

require_once 'app/models/Calificacion.php';

class CalificacionController {

    public function guardar(){

        if(!isset($_SESSION['user'])){
            header('Location: index.php');
            exit;
        }

        $data = [
            $_SESSION['user']->id,
            $_POST['producto_id'],
            $_POST['estrellas']
        ];

        (new Calificacion())->guardar($data);

        header('Location: index.php?c=producto&a=catalogo');
        exit;
    }
}
