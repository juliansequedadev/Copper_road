<?php

require_once 'app/models/Usuario.php';
require_once 'app/config/database.php';

class AuthController{

    /* ======================
       LOGIN
    ====================== */

    public function login(){
        require 'app/views/auth/login.php';
    }

    public function autenticar(){
        $email = $_POST['email'];
        $pass  = $_POST['password'];

        $user = (new Usuario())->login($email);

        if($user && password_verify($pass, $user->password)){
            $_SESSION['user'] = $user;
            header('Location: index.php?c=auth&a=redirect');
        }else{
            $_SESSION['error'] = 'Credenciales incorrectas';
            header('Location: index.php');
        }
    }

    public function redirect(){
        $rol = $_SESSION['user']->rol_id;

        if($rol == 1){
            header('Location: index.php?c=admin&a=dashboard');
        }elseif($rol == 2){
            header('Location: index.php?c=empleado&a=dashboard');
        }else{
            header('Location: index.php?c=producto&a=catalogo');
        }
        exit;
    }

    /* ======================
       REGISTRO
    ====================== */

    public function registro(){
        require 'app/views/auth/registro.php';
    }

    public function guardar(){
        $img = $_FILES['imagen']['name'] ?? 'default_user.png';

        if($img != ''){
            move_uploaded_file(
                $_FILES['imagen']['tmp_name'],
                'storage/uploads/users/' . $img
            );
        }

        $data = [
            $_POST['nombre'],
            $_POST['apellido'],
            $_POST['email'],
            $_POST['sexo'],
            $_POST['fecha'],
            $_POST['telefono'],
            $_POST['direccion'],
            password_hash($_POST['password'], PASSWORD_DEFAULT),
            $img,
            $_POST['rol_id']
        ];

        (new Usuario())->registrar($data);

        // Mostrar alerta antes de redirigir
        echo "<script>
            alert('¡Registro realizado con éxito!');
            window.location.href = 'index.php';
        </script>";
        exit;
    }


    /* ======================
       OLVIDÉ MI CONTRASEÑA
    ====================== */

    public function forgot(){
        require 'app/views/auth/forgot.php';
    }

    public function sendReset(){
        $email = $_POST['email'];
        $db = Database::connect();

        $stmt = $db->prepare("SELECT id FROM usuarios WHERE email=?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_OBJ);

        if(!$user){
            $_SESSION['error'] = 'Correo no registrado';
            header('Location: index.php?c=auth&a=forgot');
            exit;
        }

        $token = bin2hex(random_bytes(32));
        $expira = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $stmt = $db->prepare(
            "INSERT INTO password_resets(usuario_id, token, expiracion)
            VALUES (?,?,?)"
        );
        $stmt->execute([$user->id, $token, $expira]);

        // 👉 Pasamos el token a la vista
        require 'app/views/auth/reset_link.php';
    }

    public function reset(){
        require 'app/views/auth/reset.php';
    }

    public function updatePassword(){
        if($_POST['password'] !== $_POST['password2']){
            $_SESSION['error'] = 'Las contraseñas no coinciden';
            header("Location: index.php?c=auth&a=reset&token=".$_POST['token']);
            exit;
        }

        $token = $_POST['token'];
        $hash  = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $db = Database::connect();

        $stmt = $db->prepare(
            "SELECT usuario_id FROM password_resets
            WHERE token=? AND expiracion >= NOW() AND usado=0"
        );
        $stmt->execute([$token]);
        $row = $stmt->fetch(PDO::FETCH_OBJ);

        if(!$row){
            die('Token inválido o expirado');
        }

        $stmt = $db->prepare("UPDATE usuarios SET password=? WHERE id=?");
        $stmt->execute([$hash, $row->usuario_id]);

        $stmt = $db->prepare("UPDATE password_resets SET usado=1 WHERE token=?");
        $stmt->execute([$token]);

        require 'app/views/auth/reset_success.php';
    }

    public function logout(){
        session_destroy();
        header('Location: index.php');
        exit;
    }

}
