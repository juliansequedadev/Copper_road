<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Detalle de Factura</h2>

<a href="index.php?c=admin&a=facturas" class="btn">⬅️ Volver</a>

<hr>

<h2>Factura - <?= $facturaData->codigo ?></h2>

<br><br>

<a><strong>Estado actual:</strong> <u><?= ucfirst($facturaData->estado) ?></u></a>


<form method="POST" action="index.php?c=admin&a=cambiarEstado">
    <br>
    <input type="hidden" name="id" value="<?= $facturaData->id ?>">
    <label>Cambiar estado actual: </label>
    <select name="estado">
        <option value="pendiente" <?= $facturaData->estado == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
        <option value="confirmada" <?= $facturaData->estado == 'confirmada' ? 'selected' : '' ?>>Confirmada</option>
        <option value="cancelada" <?= $facturaData->estado == 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
    </select>

    <button type="submit" class="btn">Actualizar estado</button>
</form>

<hr>

<?php if (empty($detalles)): ?>
    <p>No hay productos en esta factura.</p>
<?php else: ?>

<table class="tabla-general">
<tr>
    <th>Producto</th>
    <th>Precio</th>
    <th>Cantidad</th>
    <th>Subtotal</th>
</tr>

<?php foreach ($detalles as $d): ?>
<tr>
    <td><?= htmlspecialchars($d->nombre_producto) ?></td>
    <td>$<?= number_format($d->precio, 0, ',', '.') ?></td>
    <td><?= $d->cantidad ?></td>
    <td>$<?= number_format($d->precio * $d->cantidad, 0, ',', '.') ?></td>
</tr>
<?php endforeach; ?>

</table>

<br><br>

<?php endif; ?>


<?php require 'app/views/layouts/footer.php'; ?>
