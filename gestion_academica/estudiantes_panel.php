<?php
session_start();
// Corrección: validamos el rol en minúscula
if(!isset($_SESSION['usuario']) || strtolower($_SESSION['rol'])!="estudiante"){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Estudiante</title>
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
.container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 20px;
}
.card {
  background: #fff;
  width: 220px;
  height: 120px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 8px;
  box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
  transition: transform 0.2s;
}
.card a {
  text-decoration: none;
  color: #fff;
  font-size: 18px;
  font-weight: bold;
}
.card:hover {
  transform: scale(1.05);
}
.notas { background: #17a2b8; }
.asistencias { background: #ffc107; color:#000; }
.boletin { background: #28a745; }
.logout { background: #dc3545; }
</style>
</head>
<body>
<h1>Panel Estudiante</h1>
<div class="container">
  <div class="card notas"><a href="mis_notas.php">Mis Notas</a></div>
  <div class="card asistencias"><a href="mis_asistencias.php">Mis Asistencias</a></div>
  <div class="card boletin"><a href="boletin.php">Boletín PDF</a></div>
  <div class="card logout"><a href="logout.php">Cerrar Sesión</a></div>
</div>
</body>
</html>


