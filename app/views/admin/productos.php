<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Gestión de productos</h2>

<!-- BOTONES -->
<div style="margin-top: 20px;">
    <a href="index.php?c=admin&a=dashboard" class="btn">⬅️ Volver</a>
    <a href="index.php?c=producto&a=crear" class="btn">➕ Nuevo producto</a>
</div>

<hr>

<table class="tabla-general">
    <thead>
        <tr>
            <th>Imagen</th>
            <th>Código</th>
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
                        width="60"
                    >
                </td>
                <td><?= $p->codigo ?></td>
                <td><?= $p->nombre ?></td>
                <td>$<?= number_format($p->precio,0,',','.') ?></td>
                <td><?= $p->stock ?></td>
                <td>
                    <a href="index.php?c=producto&a=editar&id=<?= $p->id ?>" class="btn">
                        ✏️ Editar
                    </a>
                    <a href="index.php?c=producto&a=eliminar&id=<?= $p->id ?>"
                       class="btn"
                       onclick="return confirm('¿Seguro que deseas eliminar este producto?')">
                        🗑️ Eliminar
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="6" style="text-align:center;">
                No hay productos registrados.
            </td>
        </tr>
    <?php endif; ?>

    </tbody>
</table>

<br><br>

<?php require 'app/views/layouts/footer.php'; ?>
