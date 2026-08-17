<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Gestión de Productos</h2>

<br>

<!-- BOTONES -->
<a href="index.php?c=empleado&a=dashboard" class="btn">⬅️ Volver</a>
<a href="index.php?c=empleado&a=crearProducto" class="btn">➕ Nuevo producto</a>

<hr>

<!-- TABLA DE PRODUCTOS -->
<table class="tabla-general">
    <thead>
        <tr>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>

    <?php if(!empty($productos)): ?>
        <?php foreach($productos as $p): ?>
            <?php
                $imagenProducto = !empty($p->imagen)
                    ? $p->imagen
                    : 'default_product.png';
            ?>
            <tr>
                <td>
                    <img
                        src="storage/uploads/products/<?= $imagenProducto ?>"
                        alt="Imagen del producto"
                        width="60">
                </td>
                <td><?= $p->nombre ?></td>
                <td>$<?= number_format($p->precio, 0, ',', '.') ?></td>
                <td><?= $p->stock ?? 0 ?></td>
                <td>
                    <a href="index.php?c=empleado&a=editarProducto&id=<?= $p->id ?>" class="btn">
                        ✏️ Editar
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="5" style="text-align:center;">
                No hay productos registrados.
            </td>
        </tr>
    <?php endif; ?>

    </tbody>
</table>

<br><br>

<?php require 'app/views/layouts/footer.php'; ?>
