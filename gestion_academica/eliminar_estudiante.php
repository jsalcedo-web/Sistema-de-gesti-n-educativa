<?php
include("sidebar.php"); // Sidebar reutilizable
$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

$id = $_GET['id'] ?? null;
if(!$id){ die("ID de estudiante no especificado"); }

// Obtener datos del estudiante
$sql = "SELECT * FROM estudiantes WHERE id='$id'";
$resultado = $conexion->query($sql);
$estudiante = $resultado->fetch_assoc();

// Eliminar estudiante
if(isset($_POST['eliminar'])){
    $sql = "DELETE FROM estudiantes WHERE id='$id'";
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
<title>Eliminar Estudiante</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin:0; padding:0; }
.content { display: flex; justify-content: center; align-items: flex-start; padding: 40px; }
.card { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); width: 600px; }

/* ===== Estilo azul igual que estudiantes ===== */
.card h2 { color: #007BFF; }
.card p { color: #007BFF; font-size: 16px; }
.card button { background: #dc3545; color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
.card button:hover { background: #c82333; }
.card a { color: #007BFF; font-weight: bold; text-decoration: none; }
.card a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="content">
  <div class="card">
    <h2>🗑️ Eliminar Estudiante</h2>
    <p>¿Seguro que deseas eliminar al estudiante <strong><?php echo $estudiante['nombre']; ?></strong> (<?php echo $estudiante['correo']; ?>, grado <?php echo $estudiante['grado']; ?>)?</p>
    <form method="POST">
      <button type="submit" name="eliminar">Sí, eliminar</button>
    </form>
    <p><a href="estudiantes.php">⬅️ Cancelar y volver</a></p>
  </div>
</div>
</body>
</html>

