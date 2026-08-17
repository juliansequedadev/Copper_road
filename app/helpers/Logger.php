<?php

class Logger {

    public static function log($mensaje){
        $fecha = date('Y-m-d H:i:s');
        $usuario = $_SESSION['user']->email ?? 'SYSTEM';

        file_put_contents(
            'storage/logs/app.log',
            "[$fecha][$usuario] $mensaje\n",
            FILE_APPEND
        );
    }
}
