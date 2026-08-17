<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Reportes y Metricas</h2>

<!-- Formulario para enviar la gráfica al PDF -->
<form action="index.php?c=reportePdf&a=productosMasVendidos" method="POST" target="_blank" id="pdfForm">
    <a href="index.php?c=admin&a=dashboard" class="btn">
        ⬅️ Volver
    </a>
    <input type="hidden" name="grafica_img" id="grafica_img_input">
    <button type="button" class="btn" id="btnDescargar">📄 Descargar Reporte en PDF</button>
</form>

<hr>

<h3>📦 Productos más vendidos</h3>
<table class="tabla-general">
<tr>
    <th>Producto</th>
    <th>Cantidad</th>
</tr>
<?php foreach($productos as $p): ?>
<tr>
    <td><?= $p->nombre ?></td>
    <td><?= $p->total ?></td>
</tr>
<?php endforeach; ?>
</table>

<hr>

<h3>💰 Ventas por día</h3>
<canvas id="ventasChart" width="400" height="200"></canvas>

<table class="tabla-general">
<tr>
    <th>Fecha</th>
    <th>Total</th>
</tr>
<?php 
$fechas = [];
$totales = [];
while($v = $ventas->fetch(PDO::FETCH_OBJ)): 
    $fechas[] = $v->fecha;
    $totales[] = $v->total;
?>
<tr>
    <td><?= $v->fecha ?></td>
    <td>$<?= number_format($v->total,0,',','.') ?></td>
</tr>
<?php endwhile; ?>
</table>

<br><br>

<?php require 'app/views/layouts/footer.php'; ?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('ventasChart').getContext('2d');

const chart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($fechas) ?>,
        datasets: [{
            label: 'Ventas por día',
            data: <?= json_encode($totales) ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            title: { display: true, text: 'Ventas por día' }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Enviar imagen al PDF
document.getElementById('btnDescargar').addEventListener('click', function() {
    const imgBase64 = chart.toBase64Image();
    document.getElementById('grafica_img_input').value = imgBase64;

    // Enviar formulario para generar PDF en nueva pestaña
    document.getElementById('pdfForm').submit();
});
</script>
