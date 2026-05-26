<?php
session_start();
if(!isset($_SESSION['usuario']) || $_SESSION['rol']!="estudiante"){
    header("Location: login.php");
    exit();
}

$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

$id_estudiante = $_SESSION['id']; // guardado en login.php

$sql = "SELECT a.id, asig.nombre AS asignatura, a.fecha, a.estado
        FROM asistencias a
        JOIN asignaturas asig ON a.asignatura_id = asig.id
        WHERE a.estudiante_id = $id_estudiante";

$resultado = $conexion->query($sql);
if(!$resultado){
    die("Error en la consulta: ".$conexion->error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mis Asistencias</title>
<style>
body {
  font-family: 'Segoe UI', sans-serif;
  background: #f4f6f9;
  margin: 0;
  padding: 40px;
}
h2 {
  text-align: center;
  color: #007bff; /* Azul para estudiantes */
  margin-bottom: 30px;
}
table {
  width: 80%;
  margin: auto;
  border-collapse: collapse;
  background: #fff;
  box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
}
th, td {
  border: 1px solid #ccc;
  padding: 10px;
  text-align: center;
}
th {
  background: #007bff; /* Azul encabezado */
  color: #fff;
}
tr:nth-child(even) {
  background: #f2f2f2;
}
</style>
</head>
<body>
<h2>📘 Mis Asistencias</h2>
<table>
<tr><th>Asignatura</th><th>Fecha</th><th>Estado</th></tr>
<?php while($fila = $resultado->fetch_assoc()){ ?>
<tr>
  <td><?php echo $fila['asignatura']; ?></td>
  <td><?php echo $fila['fecha']; ?></td>
  <td><?php echo $fila['estado']; ?></td>
</tr>
<?php } ?>
</table>
</body>
</html>


