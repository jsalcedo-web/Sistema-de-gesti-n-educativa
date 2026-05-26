<?php
$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

// Guardar curso
if(isset($_POST['guardar'])){
    $nombre = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $duracion  = $_POST['duracion'] ?? '';

    $sql = "INSERT INTO cursos (nombre, descripcion, duracion) VALUES ('$nombre','$descripcion','$duracion')";
    if($conexion->query($sql)){
        header("Location: cursos.php");
        exit();
    } else {
        echo "Error: ".$conexion->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Cursos</title>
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
  width: 600px;
}

/* ===== Estilo naranja para cursos ===== */
.card h2 { color: #fd7e14; }
form { display: flex; flex-direction: column; }
form input {
  margin-bottom: 10px;
  padding: 10px;
  border: 1px solid #fd7e14;
  border-radius: 4px;
  width: 100%;
  color: #fd7e14;
}
form input::placeholder { color: #fd7e14; opacity: 0.8; }
form button {
  background: #fd7e14;
  color: #fff;
  border: none;
  padding: 10px 20px;
  border-radius: 4px;
  cursor: pointer;
}
form button:hover { background: #e8590c; }

.card a { color: #fd7e14; font-weight: bold; text-decoration: none; }
.card a:hover { text-decoration: underline; }

.card table { width: 100%; border-collapse: collapse; margin-top: 20px; }
.card table th { background: #fd7e14; color: #fff; padding: 8px; }
.card table td { border: 1px solid #ddd; padding: 8px; text-align: center; }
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
    <a href="index.php" class="btn inicio">🏠 Ir al Inicio</a>
    <a href="logout.php" class="btn salir">❌ Cerrar Sesión</a>
  </div>
</div>

<!-- Contenido principal -->
<div class="content">
  <div class="card">
    <h2>📚 Gestión de Cursos</h2>
    <form method="POST">
      <input type="text" name="nombre" placeholder="Nombre del curso" required>
      <input type="text" name="descripcion" placeholder="Descripción" required>
      <input type="text" name="duracion" placeholder="Duración (ej: 6 meses)" required>
      <button type="submit" name="guardar">Guardar</button>
    </form>

    <table>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Duración</th>
        <th>Acciones</th>
      </tr>
      <?php
      $sql = "SELECT * FROM cursos";
      $resultado = $conexion->query($sql);
      while($fila = $resultado->fetch_assoc()){
          echo "<tr>
                  <td>".$fila['id']."</td>
                  <td>".$fila['nombre']."</td>
                  <td>".$fila['descripcion']."</td>
                  <td>".$fila['duracion']."</td>
                  <td>
                    <a href='editar_curso.php?id=".$fila['id']."'>✏️ Editar</a> |
                    <a href='eliminar_curso.php?id=".$fila['id']."'>🗑️ Eliminar</a>
                  </td>
                </tr>";
      }
      ?>
    </table>
  </div>
</div>

</body>
</html>


