<?php
session_start();
if(!isset($_SESSION['usuario']) || $_SESSION['rol']!="estudiante"){
    header("Location: login.php");
    exit();
}

$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

$id_estudiante = $_SESSION['id']; // guardado en login.php

$sql = "SELECT n.*, a.nombre AS asignatura 
        FROM notas n 
        JOIN asignaturas a ON n.asignatura_id = a.id 
        WHERE n.estudiante_id = $id_estudiante";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mis Notas</title>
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
<h2>📘 Mis Notas</h2>
<table>
<tr><th>Asignatura</th><th>Nota</th></tr>
<?php while($fila = $resultado->fetch_assoc()){ ?>
<tr>
  <td><?php echo $fila['asignatura']; ?></td>
  <td><?php echo $fila['nota']; ?></td>
</tr>
<?php } ?>
</table>
</body>
</html>
