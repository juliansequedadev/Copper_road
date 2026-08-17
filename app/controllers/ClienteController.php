<?php

class ClienteController {

    public function pago(){
        if(!isset($_SESSION['user'])){
            header('Location: index.php');
            exit;
        }

        require 'app/views/cliente/pago.php';
    }
}
