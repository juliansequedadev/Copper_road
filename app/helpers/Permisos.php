<?php

class Permisos {

    public static function admin(){
        if(!isset($_SESSION['user']) || $_SESSION['user']->rol_id != 1){
            self::denegado();
        }
    }

    public static function empleado(){
        if(!isset($_SESSION['user']) || !in_array($_SESSION['user']->rol_id, [1,2])){
            self::denegado();
        }
    }

    public static function cliente(){
        if(!isset($_SESSION['user'])){
            self::denegado();
        }
    }

    private static function denegado(){
        http_response_code(403);
        die('Acceso denegado');
    }
}
