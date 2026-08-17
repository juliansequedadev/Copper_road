<?php require 'app/views/layouts/header.php'; ?>

<div class="dashboard-main">
    <h2>Panel de Administración del Empleado</h2>

    <hr class="full-width-hr">

    <p>Bienvenido, <?= $_SESSION['user']->nombre ?> <?= $_SESSION['user']->apellido ?>.</p>

    <br>

    <h3>📋 Menú</h3>

    <ul class="dashboard-list">
        <li><a href="index.php?c=empleado&a=usuarios" class="btn">👥 Gestión de Usuarios</a></li>
        <li><a href="index.php?c=empleado&a=productos" class="btn">📦 Gestionar productos</a></li>
        <li><a href="index.php?c=EmpleadoFactura&a=listarFacturas" class="btn">📊 Gestionar Pedidos / Facturas</a></li>
        <li><a href="index.php?c=empleado&a=reportes" class="btn">📊 Reportes y métricas</a></li>
        <li><a href="index.php?c=auth&a=logout" class="btn" onclick="return confirm('¿Cerrar sesión?')">🚪 Cerrar Sesión</a></li>
    </ul>
</div>

<?php require 'app/views/layouts/footer.php'; ?>
