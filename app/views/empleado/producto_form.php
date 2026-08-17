<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado"><?= isset($producto) ? 'Editar producto' : 'Nuevo producto' ?></h2>

<br>


<hr>

<form class="form-general"
    method="POST" 
    action="index.php?c=empleado&a=<?= isset($producto) ? 'actualizarProducto' : 'guardarProducto' ?>" 
    enctype="multipart/form-data"
    class="form-container"
>

<?php if(isset($producto)): ?>
    <input type="hidden" name="id" value="<?= $producto->id ?>">
    <input type="hidden" name="imagen_actual" value="<?= $producto->imagen ?>">
<?php endif; ?>

<b>

<!-- CÓDIGO -->
<div class="form-group">
    <label>Código del producto</label>
    <input 
        type="text" 
        name="codigo" 
        required
        value="<?= $producto->codigo ?? '' ?>"
    >
</div>

<br>

<!-- NOMBRE -->
<div class="form-group">
    <label>Nombre</label>
    <input 
        type="text" 
        name="nombre" 
        required
        value="<?= $producto->nombre ?? '' ?>"
    >
</div>

<br>

<!-- DESCRIPCIÓN -->
<div class="form-group">
    <label>Descripción</label>
    <textarea 
        name="descripcion" 
        rows="4" 
        required
    ><?= $producto->descripcion ?? '' ?></textarea>
</div>

<br>

<!-- PRECIO -->
<div class="form-group">
    <label>Precio</label>
    <input 
        type="number" 
        name="precio" 
        required
        value="<?= $producto->precio ?? '' ?>"
    >
</div>

<br>

<!-- STOCK -->
<div class="form-group">
    <label>Stock</label>
    <input 
        type="number" 
        name="stock" 
        required
        value="<?= $producto->stock ?? '' ?>"
    >
</div>

<br>

<!-- IMAGEN -->
<div class="form-group">
    <label>Imagen del producto</label>

    <?php
        $imagenActual = isset($producto->imagen) && $producto->imagen
            ? $producto->imagen
            : 'default_product.png';
    ?>

    <img 
        src="storage/uploads/products/<?= $imagenActual ?>" 
        width="120"
        style="border:1px solid #ccc; padding:5px; display:block; margin-bottom:10px;"
    >

    <input type="file" name="imagen">
</div>

</b>

<!-- BOTONES -->
<div class="form-actions">
    <button type="submit" class="btn">
        <?= isset($producto) ? '✔️ Actualizar producto' : '✔️ Guardar producto' ?>
    </button>
    <button 
        type="button" 
        class="btn btn-secondary"
        onclick="window.location.href='index.php?c=empleado&a=productos'">
        ❌ Cancelar
    </button>
</div>

<br><br>

</form>

<?php require 'app/views/layouts/footer.php'; ?>
