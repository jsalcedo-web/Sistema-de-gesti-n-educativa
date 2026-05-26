<?php
include("sidebar.php"); // Sidebar reutilizable
$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

// Guardar docente
if(isset($_POST['guardar'])){
    $nombre = $_POST['nombre'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $especialidad = $_POST['especialidad'] ?? '';
    $asignatura_id = $_POST['asignatura_id'] ?? 0;

    $sql = "INSERT INTO docentes (nombre, correo, especialidad) VALUES ('$nombre','$correo','$especialidad')";
    if($conexion->query($sql)){
        $docente_id = $conexion->insert_id;
        // Vincular asignatura al docente
        if($asignatura_id > 0){
            $conexion->query("UPDATE asignaturas SET docente_id = $docente_id WHERE id = $asignatura_id");
        }
        header("Location: docentes.php");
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
<title>Gestión de Docentes</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin:0; padding:0; }
.content { display: flex; justify-content: center; align-items: flex-start; padding: 40px; }
.card { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); width: 600px; }

/* ===== Estilo verde solo para docentes ===== */
.card h2 { color: #28a745; }
.card input, .card select { border: 1px solid #28a745; padding: 10px; border-radius: 4px; margin-bottom: 10px; width: 100%; color: #28a745; }
.card input::placeholder { color: #28a745; opacity: 0.8; }
.card button { background: #28a745; color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
.card button:hover { background: #1e7e34; }
.card a { color: #28a745; font-weight: bold; text-decoration: none; }
.card a:hover { text-decoration: underline; }
.card table { width: 100%; border-collapse: collapse; margin-top: 20px; }
.card table th { background: #28a745; color: #fff; padding: 8px; }
.card table td { border: 1px solid #ddd; padding: 8px; text-align: center; }
</style>
</head>
<body>
<div class="content">
  <div class="card">
    <h2>👨‍🏫 Gestión de Docentes</h2>
    <form method="POST">
      <input type="text" name="nombre" placeholder="Nombre completo" required>
      <input type="email" name="correo" placeholder="Correo electrónico" required>
      <input type="text" name="especialidad" placeholder="Especialidad" required>
      
      <!-- Nuevo campo: asignatura -->
      <select name="asignatura_id" required>
        <option value="">-- Selecciona asignatura --</option>
        <?php
        $res = $conexion->query("SELECT id, nombre FROM asignaturas");
        while($fila = $res->fetch_assoc()){
            echo "<option value='".$fila['id']."'>".$fila['nombre']."</option>";
        }
        ?>
      </select>

      <button type="submit" name="guardar">Guardar</button>
    </form>

    <table>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo</th>
        <th>Especialidad</th>
        <th>Asignatura</th>
        <th>Acciones</th>
      </tr>
      <?php
      $sql = "SELECT d.*, a.nombre AS asignatura 
              FROM docentes d 
              LEFT JOIN asignaturas a ON d.id = a.docente_id";
      $resultado = $conexion->query($sql);
      while($fila = $resultado->fetch_assoc()){
          echo "<tr>
                  <td>".$fila['id']."</td>
                  <td>".$fila['nombre']."</td>
                  <td>".$fila['correo']."</td>
                  <td>".$fila['especialidad']."</td>
                  <td>".($fila['asignatura'] ?? 'Sin asignar')."</td>
                  <td>
                    <a href='editar_docente.php?id=".$fila['id']."'>✏️ Editar</a> |
                    <a href='eliminar_docente.php?id=".$fila['id']."'>🗑️ Eliminar</a>
                  </td>
                </tr>";
      }
      ?>
    </table>
  </div>
</div>
</body>
</html>







