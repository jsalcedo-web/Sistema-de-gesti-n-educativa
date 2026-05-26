<?php
require('fpdf/fpdf.php'); 
$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

// Recibir el ID del estudiante desde reportes.php
$estudiante_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($estudiante_id <= 0){ die("ID de estudiante inválido"); }

// Consultar datos del estudiante
$resEst = $conexion->query("SELECT * FROM estudiantes WHERE id=$estudiante_id");
if(!$resEst){ die("Error al consultar estudiante"); }
$estudiante = $resEst->fetch_assoc();

// Consultar notas del estudiante
$sql = "SELECT a.nombre AS asignatura, n.nota 
        FROM notas n 
        LEFT JOIN asignaturas a ON n.asignatura_id=a.id 
        WHERE n.estudiante_id=$estudiante_id";
$notas = $conexion->query($sql);

// Calcular promedio
$resProm = $conexion->query("SELECT AVG(nota) AS prom FROM notas WHERE estudiante_id=$estudiante_id");
$promedio = ($resProm && $fila=$resProm->fetch_assoc()) ? $fila['prom'] : 0;

// Crear PDF
$pdf = new FPDF();
$pdf->AddPage();

// Encabezado
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Boletin Academico',0,1,'C');
$pdf->Ln(5);

// Datos del estudiante
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,'Estudiante: '.$estudiante['nombre'],0,1);
$pdf->Cell(0,10,'Correo: '.$estudiante['correo'],0,1);
$pdf->Cell(0,10,'Grado: '.$estudiante['grado'],0,1);
$pdf->Ln(5);

// Tabla de notas
$pdf->SetFont('Arial','B',12);
$pdf->Cell(100,10,'Asignatura',1);
$pdf->Cell(40,10,'Nota',1);
$pdf->Ln();

$pdf->SetFont('Arial','',12);
if($notas){
    while($fila=$notas->fetch_assoc()){
        $pdf->Cell(100,10,$fila['asignatura'],1);
        $pdf->Cell(40,10,$fila['nota'],1);
        $pdf->Ln();
    }
}

// Promedio
$pdf->Ln(5);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'Promedio: '.number_format($promedio,2),0,1);

// Salida
$pdf->Output();
?>

