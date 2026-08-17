<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Gráfica de ventas</h2>

<!-- BOTÓN VOLVER -->
<div style="margin-top: 20px;">
    <a href="index.php?c=admin&a=dashboard" class="btn">
        ⬅️ Volver
    </a>
</div>

<hr>

<!-- CANVAS DE LA GRÁFICA -->
<canvas id="ventasChart" style="max-width: 800px; margin: 20px 0; display: block;"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('ventasChart').getContext('2d');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($fechas) ?>,
        datasets: [{
            label: 'Ventas confirmadas',
            data: <?= json_encode($totales) ?>,
            borderWidth: 2,
            fill: false,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true
            }
        }
    }
});
</script>

<?php require 'app/views/layouts/footer.php'; ?>
