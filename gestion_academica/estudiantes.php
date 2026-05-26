<?php
include("sidebar.php"); // Sidebar reutilizable
$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

// Guardar estudiante
if(isset($_POST['guardar'])){
    $nombre = $_POST['nombre'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $Grado  = $_POST['grado'] ?? '';

    $sql = "INSERT INTO estudiantes (nombre, correo, grado) VALUES ('$nombre','$correo','$Grado')";
    if($conexion->query($sql)){
        header("Location: estudiantes.php");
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
<title>Gestión de Estudiantes</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin:0; padding:0; }
.content { display: flex; justify-content: center; align-items: flex-start; padding: 40px; }
.card { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); width: 600px; }

/* ===== Estilo azul solo para estudiantes ===== */
.card h2 { color: #007BFF; }
.card input { border: 1px solid #007BFF; padding: 10px; border-radius: 4px; margin-bottom: 10px; width: 100%; color: #007BFF; }
.card input::placeholder { color: #007BFF; opacity: 0.8; }
.card button { background: #007BFF; color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
.card button:hover { background: #0056b3; }
.card a { color: #007BFF; font-weight: bold; text-decoration: none; }
.card a:hover { text-decoration: underline; }
.card table { width: 100%; border-collapse: collapse; margin-top: 20px; }
.card table th { background: #007BFF; color: #fff; padding: 8px; }
.card table td { border: 1px solid #ddd; padding: 8px; text-align: center; }
</style>
</head>
<body>
<div class="content">
  <div class="card">
    <h2>👨‍🎓 Gestión de Estudiantes</h2>
    <form method="POST">
      <input type="text" name="nombre" placeholder="Nombre completo" required>
      <input type="email" name="correo" placeholder="Correo electrónico" required>
      <input type="text" name="grado" placeholder="grado" required>
      <button type="submit" name="guardar">Guardar</button>
    </form>

    <table>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo</th>
        <th>Grado</th>
        <th>Acciones</th>
      </tr>
      <?php
      $sql = "SELECT * FROM estudiantes";
      $resultado = $conexion->query($sql);
      while($fila = $resultado->fetch_assoc()){
          echo "<tr>
                  <td>".$fila['id']."</td>
                  <td>".$fila['nombre']."</td>
                  <td>".$fila['correo']."</td>
                  <td>".$fila['grado']."</td>
                  <td>
                    <a href='editar_estudiante.php?id=".$fila['id']."'>✏️ Editar</a> |
                    <a href='eliminar_estudiante.php?id=".$fila['id']."'>🗑️ Eliminar</a>
                  </td>
                </tr>";
      }
      ?>
    </table>
  </div>
</div>
</body>
</html>






