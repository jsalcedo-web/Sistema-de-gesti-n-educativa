<?php
session_start();
// Validar que el usuario esté logueado y que el rol sea "admin"
if(!isset($_SESSION['usuario']) || $_SESSION['rol']!="admin"){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Admin</title>
<style>
body {
  font-family: 'Segoe UI', sans-serif;
  margin: 0;
  display: flex;
  min-height: 100vh;
  background: #f4f6f9;
}
.sidebar {
  width: 220px;
  background: #343a40;
  color: #fff;
  display: flex;
  flex-direction: column;
  padding: 20px;
}
.sidebar h2 {
  text-align: center;
  margin-bottom: 20px;
}
.sidebar a {
  color: #fff;
  text-decoration: none;
  padding: 10px;
  margin: 5px 0;
  border-radius: 4px;
  display: block;
}
.sidebar a:hover {
  background: #007bff;
}
.content {
  flex: 1;
  padding: 40px;
}
.cards {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  justify-content: center;
}
.card {
  background: #fff;
  width: 200px;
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
.card:hover { transform: scale(1.05); }
.estudiantes { background: #007BFF; }
.docentes { background: #28a745; }
.cursos { background: #fd7e14; }
.asignaturas { background: #6f42c1; }
.notas { background: #17a2b8; }
.asistencias { background: #ffc107; color:#000; }
.reportes { background: #343a40; }
.inicio-btn {
  margin-top: 20px;
  padding: 10px;
  background: #ffc107;
  color: #000;
  text-align: center;
  border-radius: 4px;
  text-decoration: none;
}
.inicio-btn:hover { background: #e0a800; }
.logout {
  margin-top: auto;
  padding: 10px;
  background: #dc3545;
  color: #fff;
  text-align: center;
  border-radius: 4px;
  text-decoration: none;
}
.logout:hover { background: #c82333; }
</style>
</head>
<body>
<div class="sidebar">
  <h2>Menú</h2>
  <a href="estudiantes.php">Estudiantes</a>
  <a href="docentes.php">Docentes</a>
  <a href="cursos.php">Cursos</a>
  <a href="asignaturas.php">Asignaturas</a>
  <a href="notas.php">Notas</a>
  <a href="asistencias.php">Asistencias</a>
  <a href="reportes.php">Reportes</a>
  <a class="inicio-btn" href="admin_panel.php">🏠 Ir al Inicio</a>
  <a class="logout" href="logout.php">Cerrar Sesión</a>
</div>

<div class="content">
  <h1>Panel Administrativo</h1>
  <p>Bienvenido <strong><?php echo $_SESSION['usuario']; ?></strong>, tu rol es <strong><?php echo $_SESSION['rol']; ?></strong>.</p>
  <div class="cards">
    <div class="card estudiantes"><a href="estudiantes.php">Estudiantes</a></div>
    <div class="card docentes"><a href="docentes.php">Docentes</a></div>
    <div class="card cursos"><a href="cursos.php">Cursos</a></div>
    <div class="card asignaturas"><a href="asignaturas.php">Asignaturas</a></div>
    <div class="card notas"><a href="notas.php">Notas</a></div>
    <div class="card asistencias"><a href="asistencias.php">Asistencias</a></div>
    <div class="card reportes"><a href="reportes.php">Reportes</a></div>
  </div>
</div>
</body>
</html>


