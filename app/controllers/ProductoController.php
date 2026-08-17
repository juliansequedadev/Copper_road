<?php
require_once 'app/models/Producto.php';
require_once 'app/config/database.php';

class ProductoController{

    /* ======================
       SEGURIDAD ADMIN
    ====================== */

    private function validarAdmin(){
        if(!isset($_SESSION['user']) || $_SESSION['user']->rol_id != 1){
            header('Location: index.php');
            exit;
        }
    }

    /* ======================
       CATÁLOGO CLIENTE
    ====================== */

    public function catalogo(){
        $db = Database::connect();
        $q = $_GET['q'] ?? '';
        $f = $_GET['f'] ?? 'nombre';

        $permitidos = ['nombre','codigo','descripcion','precio','stock'];
        if(!in_array($f, $permitidos)){
            $f = 'nombre';
        }

        $where = '';
        $params = [];

        if($q !== ''){
            $where = "WHERE p.$f LIKE ?";
            $params[] = "%$q%";
        }

        $sql = "
            SELECT 
                p.*,
                IFNULL(AVG(c.estrellas),0) AS rating,
                COUNT(c.id) AS total_votos,
                IFNULL(SUM(fd.cantidad),0) AS vendidos
            FROM productos p
            LEFT JOIN calificaciones c ON c.producto_id = p.id
            LEFT JOIN factura_detalle fd ON fd.producto_id = p.id
            $where
            GROUP BY p.id
            ORDER BY rating DESC, vendidos DESC
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        $productos = $stmt->fetchAll(PDO::FETCH_OBJ);

        require 'app/views/cliente/catalogo.php';
    }


    /* ======================
       ADMIN
    ====================== */

    public function admin(){
        $this->validarAdmin();
        $productos = (new Producto())->getAll();
        require 'app/views/admin/productos.php';
    }

    public function crear(){
        $this->validarAdmin();
        require 'app/views/admin/producto_form.php';
    }

    public function guardar(){
        $this->validarAdmin();

        $img = $_FILES['imagen']['name'] ?: 'default_product.png';

        if($_FILES['imagen']['name']){
            move_uploaded_file(
                $_FILES['imagen']['tmp_name'],
                'storage/uploads/products/'.$img
            );
        }

        $data = [
            $_POST['codigo'],
            $_POST['nombre'],
            $_POST['descripcion'],
            $_POST['precio'],
            $_POST['stock'],
            $img
        ];

        (new Producto())->create($data);
        header('Location: index.php?c=producto&a=admin');
    }

    public function editar(){
        $this->validarAdmin();
        $producto = (new Producto())->getById($_GET['id']);
        require 'app/views/admin/producto_form.php';
    }

    public function actualizar(){
        $this->validarAdmin();

        $img = $_FILES['imagen']['name'] ?: $_POST['imagen_actual'];

        if($_FILES['imagen']['name']){
            move_uploaded_file(
                $_FILES['imagen']['tmp_name'],
                'storage/uploads/products/'.$img
            );
        }

        $data = [
            $_POST['codigo'],
            $_POST['nombre'],
            $_POST['descripcion'],
            $_POST['precio'],
            $_POST['stock'],
            $img,
            $_POST['id']
        ];

        (new Producto())->update($data);
        header('Location: index.php?c=producto&a=admin');
    }

    public function eliminar(){
        $this->validarAdmin();
        (new Producto())->delete($_GET['id']);
        header('Location: index.php?c=producto&a=admin');
    }

}
