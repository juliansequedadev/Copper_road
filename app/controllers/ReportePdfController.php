<?php

require_once 'app/models/Producto.php';
require_once 'public/libs/fpdf/fpdf.php';

class ReportePdfController {

    public function productosMasVendidos() {
        // Permitir administradores y empleados
        if(!isset($_SESSION['user']) || ($_SESSION['user']->rol_id != 1 && $_SESSION['user']->rol_id != 2)){
            header('Location: index.php');
            exit;
        }

        // Obtener productos más vendidos
        $productos = (new Producto())->masVendidos();
        $fecha = date('d-m-Y');

        $pdf = new FPDF();
        $pdf->AddPage();

        // Título principal
        $pdf->SetFont('Arial','B',14);
        $pdf->Cell(0,10,'Reporte General de los Productos mas Vendidos',0,1,'C');

        // Fecha alineada a la izquierda
        $pdf->SetFont('Arial','',10);
        $pdf->Cell(0,10,"Fecha: $fecha",0,1,'L');

        // Subtítulo tabla
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(0,10,'Tabla de Productos Destacados',0,1,'L');

        // Tabla de productos
        $pdf->SetFont('Arial','B',10);
        $pdf->Cell(120,8,'Producto',1);
        $pdf->Cell(40,8,'Cantidad',1);
        $pdf->Ln();

        $pdf->SetFont('Arial','',10);
        foreach($productos as $p){
            $pdf->Cell(120,8,utf8_decode($p->nombre),1);
            $pdf->Cell(40,8,$p->total,1);
            $pdf->Ln();
        }

        // Subtítulo gráfica
        $pdf->Ln(5);
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(0,10,'Grafica de Ventas',0,1,'L');

        // Insertar imagen de la gráfica enviada desde frontend
        if(!empty($_POST['grafica_img'])){
            $img = $_POST['grafica_img'];
            $img = str_replace('data:image/png;base64,', '', $img);
            $img = str_replace(' ', '+', $img);
            $data = base64_decode($img);
            $file = tempnam(sys_get_temp_dir(), 'chart') . '.png';
            file_put_contents($file, $data);
            $pdf->Image($file, null, null, 180); // Ajusta ancho según necesites
            unlink($file);
        }

        // Limpiar cualquier salida previa para evitar errores de FPDF
        if (ob_get_length()) {
            ob_end_clean();
        }

        // Generar el PDF con nombre dinámico
        $pdf->Output('D', "reporte_productos_mas_vendidos_$fecha.pdf");
        exit; // Detener ejecución después de descargar PDF
    }
}
