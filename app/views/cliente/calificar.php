<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Calificar producto</h2>

<form method="POST" action="index.php?c=calificacion&a=guardar">
    <input type="hidden" name="producto_id" value="<?= $_GET['id'] ?>">

    <label>Estrellas</label>
    <select name="estrellas">
        <option value="1">⭐</option>
        <option value="2">⭐⭐</option>
        <option value="3">⭐⭐⭐</option>
        <option value="4">⭐⭐⭐⭐</option>
        <option value="5">⭐⭐⭐⭐⭐</option>
    </select>

    <button type="submit">Enviar</button>
</form>

<?php require 'app/views/layouts/footer.php'; ?>
