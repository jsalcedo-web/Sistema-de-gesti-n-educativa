<?php
$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

// Función para contar registros de cada tabla
function contarRegistros($conexion, $tabla){
    $resultado = $conexion->query("SELECT COUNT(*) AS total FROM $tabla");
    if($resultado){
        $fila = $resultado->fetch_assoc();
        return $fila['total'];
    } else {
        return 0;
    }
}

$estudiantes = contarRegistros($conexion,"estudiantes");
$docentes    = contarRegistros($conexion,"docentes");
$cursos      = contarRegistros($conexion,"cursos");
$asignaturas = contarRegistros($conexion,"asignaturas");
$notas       = contarRegistros($conexion,"notas");
$asistencias = contarRegistros($conexion,"asistencias");

// Traer lista de estudiantes para boletines
$listaEstudiantes = $conexion->query("SELECT * FROM estudiantes");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reportes Generales</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin:0; padding:0; }

/* ===== Barra lateral ===== */
.sidebar {
  position: fixed;
  top: 0; left: 0;
  width: 220px; height: 100%;
  background: #343a40;
  padding: 20px;
}
.sidebar h2 { color: #fff; margin-bottom: 20px; }
.sidebar ul { list-style: none; padding: 0; }
.sidebar ul li { margin: 10px 0; }
.sidebar ul li a { color: #fff; text-decoration: none; }
.sidebar ul li a:hover { text-decoration: underline; }

.sidebar-buttons {
  margin-top: 30px;
  display: flex;
  flex-direction: column;
  gap: 10px;
}
.btn {
  display: block;
  text-align: center;
  padding: 10px;
  border-radius: 4px;
  font-weight: bold;
  text-decoration: none;
}
.btn.inicio { background: #ffc107; color: #000; }
.btn.inicio:hover { background: #e0a800; }
.btn.salir { background: #dc3545; color: #fff; }
.btn.salir:hover { background: #bd2130; }

/* ===== Contenido ===== */
.content { margin-left: 240px; padding: 40px; }
.card {
  background: #fff;
  padding: 30px;
  border-radius: 8px;
  box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
  width: 900px;
}

/* ===== Estilo gris oscuro para reportes ===== */
.card h2 { color: #343a40; }
.card table { width: 100%; border-collapse: collapse; margin-top: 20px; }
.card table th { background: #343a40; color: #fff; padding: 8px; }
.card table td { border: 1px solid #ddd; padding: 8px; text-align: center; }

.pdf-btn {
  display: inline-block;
  margin-top: 20px;
  background: #343a40;
  color: #fff;
  padding: 10px 15px;
  border-radius: 4px;
  text-decoration: none;
}
.pdf-btn:hover { background: #1d2124; }
</style>
</head>
<body>

<!-- Barra lateral -->
<div class="sidebar">
  <h2>Menú</h2>
  <ul>
    <li><a href="estudiantes.php">Estudiantes</a></li>
    <li><a href="docentes.php">Docentes</a></li>
    <li><a href="cursos.php">Cursos</a></li>
    <li><a href="asignaturas.php">Asignaturas</a></li>
    <li><a href="notas.php">Notas</a></li>
    <li><a href="asistencias.php">Asistencias</a></li>
    <li><a href="reportes.php">Reportes</a></li>
  </ul>
  <div class="sidebar-buttons">
    <a href="admin_panel.php" class="btn inicio">🏠 Ir al Inicio</a>
    <a href="logout.php" class="btn salir">❌ Cerrar Sesión</a>
  </div>
</div>

<!-- Contenido principal -->
<div class="content">
  <div class="card">
    <h2>📊 Reportes Generales</h2>
    <table>
      <tr>
        <th>Módulo</th>
        <th>Total Registros</th>
      </tr>
      <tr><td>Estudiantes</td><td><?php echo $estudiantes; ?></td></tr>
      <tr><td>Docentes</td><td><?php echo $docentes; ?></td></tr>
      <tr><td>Cursos</td><td><?php echo $cursos; ?></td></tr>
      <tr><td>Asignaturas</td><td><?php echo $asignaturas; ?></td></tr>
      <tr><td>Notas</td><td><?php echo $notas; ?></td></tr>
      <tr><td>Asistencias</td><td><?php echo $asistencias; ?></td></tr>
    </table>

    <h2 style="margin-top:30px;">📄 Boletines Individuales</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo</th>
        <th>Grado</th>
        <th>Acciones</th>
      </tr>
      <?php
      if($listaEstudiantes){
        while($fila = $listaEstudiantes->fetch_assoc()){
          echo "<tr>
                  <td>".$fila['id']."</td>
                  <td>".$fila['nombre']."</td>
                  <td>".$fila['correo']."</td>
                  <td>".$fila['grado']."</td>
                  <td>
                    <a href='boletin.php?id=".$fila['id']."' target='_blank'>📄 Generar Boletín</a>
                  </td>
                </tr>";
        }
      }
      ?>
    </table>
  </div>
</div>

</body>
</html>




