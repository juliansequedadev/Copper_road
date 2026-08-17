<?php require 'app/views/layouts/header.php'; ?>

<div class="dashboard-main">
    <h2 class="titulo-centrado">Panel Administrador</h2>

    <hr class="full-width-hr">

    <h3>📋 Menú</h3>

    <ul class="dashboard-list">
        <li><a href="index.php?c=usuario&a=index" class="btn">👥 Gestión de Usuarios</a></li>
        <li><a href="index.php?c=producto&a=admin" class="btn">📦 Gestionar productos</a></li>
        <li><a href="index.php?c=admin&a=facturas" class="btn">📦 Gestionar Pedidos / Facturas</a></li>
        <li><a href="index.php?c=reporte&a=index" class="btn">📊 Reportes y métricas</a></li>
        <li><a href="index.php?c=grafica&a=ventas" class="btn">📊 Gráfico de ventas</a></li>
        <li><a href="index.php?c=auth&a=logout" class="btn" onclick="return confirm('¿Cerrar sesión?')">🚪 Cerrar Sesión</a></li>
    </ul>
</div>

<?php require 'app/views/layouts/footer.php'; ?>
