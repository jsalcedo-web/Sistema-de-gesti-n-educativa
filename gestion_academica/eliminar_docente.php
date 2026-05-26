<?php
include("sidebar.php"); // Sidebar reutilizable
$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

$id = $_GET['id'] ?? null;
if(!$id){ die("ID de docente no especificado"); }

// Obtener datos del docente
$sql = "SELECT * FROM docentes WHERE id='$id'";
$resultado = $conexion->query($sql);
$docente = $resultado->fetch_assoc();

// Eliminar docente
if(isset($_POST['eliminar'])){
    // Primero liberar asignaturas vinculadas a este docente
    $conexion->query("UPDATE asignaturas SET docente_id = NULL WHERE docente_id = $id");

    // Luego eliminar el docente
    $sql = "DELETE FROM docentes WHERE id='$id'";
    if($conexion->query($sql)){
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
<title>Eliminar Docente</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin:0; padding:0; }
.content { display: flex; justify-content: center; align-items: flex-start; padding: 40px; }
.card { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); width: 600px; }

/* ===== Estilo verde solo para docentes ===== */
.card h2 { color: #28a745; }
.card p { color: #28a745; font-size: 16px; }
.card button { background: #dc3545; color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
.card button:hover { background: #c82333; }
.card a { color: #28a745; font-weight: bold; text-decoration: none; }
.card a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="content">
  <div class="card">
    <h2>🗑️ Eliminar Docente</h2>
    <p>¿Seguro que deseas eliminar al docente <strong><?php echo $docente['nombre']; ?></strong> (<?php echo $docente['correo']; ?>)?</p>
    <form method="POST">
      <button type="submit" name="eliminar">Sí, eliminar</button>
    </form>
    <p><a href="docentes.php">⬅️ Cancelar y volver</a></p>
  </div>
</div>
</body>
</html>


