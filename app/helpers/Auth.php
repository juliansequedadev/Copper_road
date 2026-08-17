<?php

class Auth {

    public static function check(){
        if(!isset($_SESSION['user'])){
            header('Location: index.php');
            exit;
        }
    }

    public static function admin(){
        self::check();
        if($_SESSION['user']->rol_id != 1){
            header('Location: index.php');
            exit;
        }
    }
}
