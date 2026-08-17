<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Detalle de factura</h2>

<br>
<a href="index.php?c=factura&a=misFacturas" class="btn">⬅️ Volver</a>

<hr>

<br>
<a><strong>Código:</strong> <?= $factura->codigo ?></a>
<br><br>
<a><strong>Fecha:</strong> <?= $factura->creado ?></a>
<br><br>
<a><strong>Estado:</strong> <?= ucfirst($factura->estado) ?></a>
<br>

<table class="tabla-general">
    <tr>
        <th>Producto</th>
        <th>Precio</th>
        <th>Cantidad</th>
        <th>Subtotal</th>
    </tr>

<?php foreach($detalles as $d): ?>
<tr>
    <td><?= htmlspecialchars($d->nombre_producto) ?></td>
    <td>$<?= number_format($d->precio, 0, ',', '.') ?></td>
    <td><?= $d->cantidad ?></td>
    <td>$<?= number_format($d->precio * $d->cantidad, 0, ',', '.') ?></td>
</tr>
<?php endforeach; ?>

</table>

<br><br>

<?php require 'app/views/layouts/footer.php'; ?>
