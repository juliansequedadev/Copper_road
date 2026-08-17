<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Compras</h2>

<br>

<a href="index.php?c=producto&a=catalogo" class="btn">⬅️ Volver al catálogo</a>

<hr>

<?php if(empty($facturas)): ?>
    <p>No has realizado compras aún.</p>
<?php else: ?>

<table class="tabla-general">
    <tr>
        <th>Código</th>
        <th>Fecha</th>
        <th>Total</th>
        <th>Estado</th>
        <th>Detalle</th>
    </tr>

<?php foreach($facturas as $f): ?>
<tr>
    <td><?= $f->codigo ?></td>
    <td><?= $f->creado ?></td>
    <td>$<?= number_format($f->total, 0, ',', '.') ?></td>
    <td><?= ucfirst($f->estado) ?></td>
    <td>
        <a href="index.php?c=factura&a=detalle&id=<?= $f->id ?>" class="btn">
            🔎 Ver detalle
        </a>
    </td>
</tr>
<?php endforeach; ?>

</table>

<?php endif; ?>

<?php require 'app/views/layouts/footer.php'; ?>
