<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Confirmar compra</h2>

<table class="tabla-general">
    <tr>
        <th>Producto</th>
        <th>Precio</th>
        <th>Cantidad</th>
        <th>Subtotal</th>
    </tr>

<?php foreach($productos as $p): ?>
<tr>
    <td><?= htmlspecialchars($p->nombre) ?></td>
    <td>$<?= number_format($p->precio,0,',','.') ?></td>
    <td><?= $p->cantidad ?></td>
    <td>$<?= number_format($p->subtotal,0,',','.') ?></td>
</tr>
<?php endforeach; ?>
</table>

<h3>Total a pagar: $<?= number_format($total,0,',','.') ?></h3>

<br>

<form action="index.php?c=factura&a=confirmar" method="POST">
    <button type="submit"
        onclick="return confirm('¿Confirmar compra?')">
        Confirmar compra
    </button>
</form>

<br>

<a href="index.php?c=carrito&a=ver">Volver al carrito</a>

<?php require 'app/views/layouts/footer.php'; ?>
