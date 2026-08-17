<?php

class Usuario{
    private $db;

    public function __construct(){
        $this->db = Database::connect();
    }

    /* ======================
       LOGIN
    ====================== */

    public function login($email){
        $stmt = $this->db->prepare(
            "SELECT * FROM usuarios WHERE email = ?"
        );
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /* ======================
       LISTAR / OBTENER
    ====================== */

    public function getAll(){
        $sql = "
            SELECT u.*, r.nombre AS rol
            FROM usuarios u
            JOIN roles r ON u.rol_id = r.id
            ORDER BY u.rol_id ASC, u.id DESC
        ";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_OBJ);
    }

    public function getById($id){
        $stmt = $this->db->prepare(
            "SELECT * FROM usuarios WHERE id=?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /* ======================
       ADMIN - CRUD COMPLETO
    ====================== */

    public function crearDesdeAdmin($data){
        $sql = "
            INSERT INTO usuarios
            (nombre, apellido, email, sexo, fecha_nacimiento, telefono, direccion, password, rol_id, imagen)
            VALUES (?,?,?,?,?,?,?,?,?,?)
        ";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function updateDesdeAdmin($data){
        $sql = "
            UPDATE usuarios SET
                nombre=?,
                apellido=?,
                email=?,
                sexo=?,
                fecha_nacimiento=?,
                telefono=?,
                direccion=?,
                password=?,
                rol_id=?,
                imagen=?
            WHERE id=?
        ";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id){
        $stmt = $this->db->prepare(
            "DELETE FROM usuarios WHERE id=?"
        );
        return $stmt->execute([$id]);
    }

    /* ======================
       EMPLEADO - SIN ELIMINAR ADMIN
    ====================== */
    
    public function crearDesdeEmpleado($data){
        // Forzar que NO cree admins
        if($data[8] == 1){
            return false;
        }
        return $this->crearDesdeAdmin($data);
    }

    public function updateDesdeEmpleado($data){
        // Evitar cambiar a ADMIN
        if($data[8] == 1){
            return false;
        }
        return $this->updateDesdeAdmin($data);
    }

    public function registrar($data){
        $sql = "
            INSERT INTO usuarios
            (nombre, apellido, email, sexo, fecha_nacimiento, telefono, direccion, password, imagen, rol_id)
            VALUES (?,?,?,?,?,?,?,?,?,?)";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }
}
