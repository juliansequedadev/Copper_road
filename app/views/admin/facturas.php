<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Gestión de Facturas</h2>

<!-- BOTÓN VOLVER -->
<div style="margin-top: 20px;">
    <a href="index.php?c=admin&a=dashboard" class="btn">
        ⬅️ Volver
    </a>
</div>

<hr>

<?php if (empty($facturas)): ?>
    <p>No hay facturas registradas.</p>
<?php else: ?>

<table class="tabla-general">
    <tr>
        <th>Código</th>
        <th>Cliente</th>
        <th>Total</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>

<?php foreach ($facturas as $f): ?>
<tr>
    <td><?= $f->codigo ?></td>
    <td><?= $f->email ?></td>
    <td>$<?= number_format($f->total, 0, ',', '.') ?></td>
    <td><?= ucfirst($f->estado) ?></td>
    <td>
        <a href="index.php?c=admin&a=detalle&id=<?= $f->id ?>" class="btn">
           ⚙️ Gestionar
        </a>
    </td>
</tr>
<?php endforeach; ?>

</table>

<br><br>

<?php endif; ?>

<?php require 'app/views/layouts/footer.php'; ?>
