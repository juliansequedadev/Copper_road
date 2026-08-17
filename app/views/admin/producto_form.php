<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado"><?= isset($producto) ? 'Editar producto' : 'Nuevo producto' ?></h2>

<hr>

<br>

<form class="form-general"
    method="POST" 
    action="index.php?c=producto&a=<?= isset($producto) ? 'actualizar' : 'guardar' ?>" 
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
    <label for="codigo">Código del producto</label>
    <input 
        type="text" 
        name="codigo" 
        id="codigo"
        placeholder="Ej: PROD-001"
        required
        value="<?= $producto->codigo ?? '' ?>"
    >
</div>

<br>

<!-- NOMBRE -->
<div class="form-group">
    <label for="nombre">Nombre del producto</label>
    <input 
        type="text" 
        name="nombre" 
        id="nombre"
        placeholder="Nombre del producto"
        required
        value="<?= $producto->nombre ?? '' ?>"
    >
</div>

<br>

<!-- DESCRIPCIÓN -->
<div class="form-group">
    <label for="descripcion">Descripción</label>
    <textarea 
        name="descripcion" 
        id="descripcion"
        placeholder="Describe el producto"
        rows="4"
        required
    ><?= $producto->descripcion ?? '' ?></textarea>
</div>

<br>

<!-- PRECIO -->
<div class="form-group">
    <label for="precio">Precio</label>
    <input 
        type="number" 
        name="precio" 
        id="precio"
        placeholder="Ej: 25000"
        required
        value="<?= $producto->precio ?? '' ?>"
    >
</div>

<br>

<!-- STOCK -->
<div class="form-group">
    <label for="stock">Stock disponible</label>
    <input 
        type="number" 
        name="stock" 
        id="stock"
        placeholder="Cantidad en inventario"
        required
        value="<?= $producto->stock ?? '' ?>"
    >
</div>

<br>

<!-- IMAGEN -->
<div class="form-group">
    <label for="imagen">Imagen del producto</label>
    <?php if(isset($producto) && $producto->imagen): ?>
        <a style="margin-top:5px;">
            <br>
            <img 
                src="storage/uploads/products/<?= $producto->imagen ?>" 
                width="120"
                style="border:1px solid #ccc; padding:5px;"
            >
        </a>
    <?php endif; ?>
    <br />
    <input type="file" name="imagen" id="imagen">
</b>
    
</div>


<!-- BOTONES -->
<div class="form-actions">
    <button type="submit" class="btn">
        <?= isset($producto) ? '✔️ Actualizar producto' : '✔️ Guardar producto' ?>
    </button>
    <button 
        type="button" 
        class="btn btn-secondary"
        onclick="window.location.href='index.php?c=producto&a=admin'">
        ❌ Cancelar
    </button>
</div>

<br><br>

</form>

<?php require 'app/views/layouts/footer.php'; ?>
