<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Gestión de Pedidos / Facturas</h2>

<!-- BOTÓN VOLVER -->
<div style="margin-top: 20px;">
    <a href="index.php?c=empleado&a=dashboard" class="btn">
        ⬅️ Volver
    </a>
</div>

<hr>

<?php if (empty($facturas)): ?>
    <p>No hay facturas registradas.</p>
<?php else: ?>

<table class="tabla-general">
    <thead>
        <tr>
            <th>Código</th>
            <th>Cliente</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($facturas as $f): ?>
        <tr>
            <td><?= htmlspecialchars($f->codigo) ?></td>
            <td><?= htmlspecialchars($f->email) ?></td>
            <td>$<?= number_format($f->total, 0, ',', '.') ?></td>
            <td><?= ucfirst($f->estado) ?></td>
            <td>
                <a href="index.php?c=EmpleadoFactura&a=detalle&id=<?= $f->id ?>" class="btn-accion">
                    ⚙️ Gestionar
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<br><br>

<?php endif; ?>

<?php require 'app/views/layouts/footer.php'; ?>
