<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Carrito de compras</h2>

<br><br>

<a href="index.php?c=producto&a=catalogo" class="btn">⬅️ Volver al catálogo</a>
<a href="index.php?c=carrito&a=vaciar" onclick="return confirm('¿Deseas Vaciar el carrito?')" class="btn">
🗑️ Vaciar Carrito
</a>
<hr>

<?php if(empty($productos)): ?>
    <p>Tu carrito está vacío</p> 
<?php else: ?>

<table class="tabla-general">
    <tr>
        <th>Producto</th>
        <th>Precio</th>
        <th>Cantidad</th>
        <th>Subtotal</th>
        <th>Acción</th>
    </tr>

<?php $total = 0; ?>

<?php foreach($productos as $p): ?>
<?php $total += $p->subtotal; ?>
<tr>
    <td><?= htmlspecialchars($p->nombre) ?></td>
    <td>$<?= number_format($p->precio,0,',','.') ?></td>
    <td><?= $p->cantidad ?></td>
    <td>$<?= number_format($p->subtotal,0,',','.') ?></td>
    <td>
        <a href="index.php?c=carrito&a=eliminar&id=<?= $p->id ?>"
           onclick="return confirm('¿Deseas sacar este producto de la lista?')" class="btn">
           ❌ Quitar
        </a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<hr>

<h3>Total a Pagar: <a style="color: #8b0000ff;">$<?= number_format($total,0,',','.') ?></a></h3>

<a href="index.php?c=cliente&a=pago" class="btn">✔️ Realizar Compra</a>

<br><br>

<?php endif; ?>

<?php require 'app/views/layouts/footer.php'; ?>
