<?php
session_start();
if(!isset($_SESSION['usuario']) || $_SESSION['rol']!="docente"){
    header("Location: login.php");
    exit();
}

$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

$id_docente = $_SESSION['id']; // guardado en login.php

// Consulta: asistencias solo de las asignaturas del docente
$sql = "SELECT a.id, e.nombre AS estudiante, asig.nombre AS asignatura, a.fecha, a.estado
        FROM asistencias a
        JOIN estudiantes e ON a.estudiante_id = e.id
        JOIN asignaturas asig ON a.asignatura_id = asig.id
        WHERE asig.docente_id = ?";

$stmt = $conexion->prepare($sql);
if(!$stmt){
    die("Error en la consulta: ".$conexion->error);
}
$stmt->bind_param("i", $id_docente);
$stmt->execute();
$resultado = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Asistencias Docente</title>
<style>
body {
  font-family: 'Segoe UI', sans-serif;
  background: #f4f6f9;
  margin: 0;
  padding: 40px;
}
h1 {
  text-align: center;
  color: #343a40;
  margin-bottom: 30px;
}
table {
  width: 100%;
  border-collapse: collapse;
  background: #fff;
  box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
}
th, td {
  padding: 12px;
  border: 1px solid #ddd;
  text-align: center;
}
th {
  background: #007bff;
  color: #fff;
}
tr:nth-child(even) {
  background: #f2f2f2;
}
</style>
</head>
<body>
<h1>Asistencias de mis asignaturas</h1>
<table>
  <tr>
    <th>Estudiante</th>
    <th>Asignatura</th>
    <th>Fecha</th>
    <th>Estado</th>
  </tr>
  <?php while($fila = $resultado->fetch_assoc()){ ?>
  <tr>
    <td><?php echo $fila['estudiante']; ?></td>
    <td><?php echo $fila['asignatura']; ?></td>
    <td><?php echo $fila['fecha']; ?></td>
    <td><?php echo $fila['estado']; ?></td>
  </tr>
  <?php } ?>
</table>
</body>
</html>

