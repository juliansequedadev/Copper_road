<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Realizar pedido</h2>

<br>

<hr>

<form class="form-general" method="POST" action="index.php?c=factura&a=confirmar">
    <label><b>Número de tarjeta</b></label>
    <input type="text" required maxlength="16">
    <br>
    <label><b>Fecha vencimiento</b></label>
    <input type="month" required>
    <br>
    <label><b>CVV</b></label>
    <input type="password" required maxlength="4">
    <br>
    <div class="form-actions">
        <button type="submit" class="btn">✔️ Confirmar Pago</button>
    </div>
</form>

<?php require 'app/views/layouts/footer.php'; ?>
