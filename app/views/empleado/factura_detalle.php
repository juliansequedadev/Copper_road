<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Detalle de Pedido / Factura</h2>

<!-- BOTÓN VOLVER -->
<div style="margin-top: 20px;">
    <a href="index.php?c=EmpleadoFactura&a=listarFacturas" class="btn">
        ⬅️ Volver
    </a>
</div>

<hr>

<h3>Factura - <?= htmlspecialchars($facturaData->codigo) ?></h3>

<a><strong>Estado actual:</strong> <u><?= ucfirst($facturaData->estado) ?></u></a>

<form method="POST" action="index.php?c=EmpleadoFactura&a=cambiarEstado">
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
    <thead>
        <tr>
            <th>Producto</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($detalles as $d): ?>
        <tr>
            <td><?= htmlspecialchars($d->nombre_producto) ?></td>
            <td>$<?= number_format($d->precio, 0, ',', '.') ?></td>
            <td><?= $d->cantidad ?></td>
            <td>$<?= number_format($d->precio * $d->cantidad, 0, ',', '.') ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<br><br>

<?php endif; ?>

<?php require 'app/views/layouts/footer.php'; ?>
