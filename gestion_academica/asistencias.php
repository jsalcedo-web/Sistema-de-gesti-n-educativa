<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

// Guardar asistencia
if(isset($_POST['guardar'])){
    $estudiante_id = $_POST['estudiante_id'] ?? '';
    $asignatura_id = $_POST['asignatura_id'] ?? '';
    $fecha  = $_POST['fecha'] ?? '';
    $estado = $_POST['estado'] ?? '';

    $sql = "INSERT INTO asistencias (estudiante_id, asignatura_id, fecha, estado) 
            VALUES ('$estudiante_id','$asignatura_id','$fecha','$estado')";
    if($conexion->query($sql)){
        header("Location: asistencias.php");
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
<title>Gestión de Asistencias</title>
<link rel="stylesheet" href="estilos.css">
<style>
body { font-family:'Segoe UI',Arial,sans-serif; background:#f4f6f9; margin:0; padding:0; color:#333; }
.content { margin-left:240px; padding:40px; }
.card {
  background:#fff; padding:30px; border-radius:8px;
  box-shadow:0px 4px 8px rgba(0,0,0,0.1); width:700px;
}
.card h2 { color:#007bff; font-size:20px; margin-bottom:20px; }
form { display:flex; flex-direction:column; }
form input, form select {
  margin-bottom:10px; padding:10px; border:1px solid #007bff;
  border-radius:4px; width:100%; font-size:14px; color:#007bff;
}
form button {
  background:#007bff; color:#fff; border:none; padding:10px 20px;
  border-radius:4px; cursor:pointer; font-size:15px; font-weight:bold;
}
form button:hover { background:#0056b3; }
.card table { width:100%; border-collapse:collapse; margin-top:20px; }
.card table th {
  background:#007bff; color:#fff; padding:10px; font-size:14px;
}
.card table td {
  border:1px solid #ddd; padding:8px; text-align:center; font-size:13px;
}
</style>
</head>
<body>

<?php
// Sidebar según rol
if($_SESSION['rol'] == "admin"){
    include 'sidebar_admin.php';   // menú completo oscuro
} elseif($_SESSION['rol'] == "docente"){
    include 'sidebar_docente.php'; // menú verde exclusivo
}
?>

<div class="content">
  <div class="card">
    <h2>📅 Asistencias de mis asignaturas</h2>
    <form method="POST">
      <input type="text" name="estudiante_id" placeholder="ID del estudiante" required>
      <input type="text" name="asignatura_id" placeholder="ID de la asignatura" required>
      <input type="date" name="fecha" required>
      <select name="estado" required>
        <option value="">Seleccione estado</option>
        <option value="Presente">Presente</option>
        <option value="Ausente">Ausente</option>
        <option value="Justificado">Justificado</option>
      </select>
      <button type="submit" name="guardar">Guardar</button>
    </form>

    <table>
      <tr>
        <th>Estudiante</th>
        <th>Asignatura</th>
        <th>Fecha</th>
        <th>Estado</th>
        <th>Acciones</th>
      </tr>
      <?php
      $sql = "SELECT * FROM asistencias";
      $resultado = $conexion->query($sql);
      while($fila = $resultado->fetch_assoc()){
          echo "<tr>
                  <td>".$fila['estudiante_id']."</td>
                  <td>".$fila['asignatura_id']."</td>
                  <td>".$fila['fecha']."</td>
                  <td>".$fila['estado']."</td>
                  <td>
                    <a href='editar_asistencia.php?id=".$fila['id']."'>✏️ Editar</a> |
                    <a href='eliminar_asistencia.php?id=".$fila['id']."'>🗑️ Eliminar</a>
                  </td>
                </tr>";
      }
      ?>
    </table>
  </div>
</div>

</body>
</html>


