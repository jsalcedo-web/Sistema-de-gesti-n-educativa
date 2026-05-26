<?php
include("sidebar.php");
$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

$id = $_GET['id'] ?? null;
if(!$id){ die("ID de asignatura no especificado"); }

$sql = "SELECT * FROM asignaturas WHERE id='$id'";
$resultado = $conexion->query($sql);

if($resultado && $resultado->num_rows > 0){
    $asignatura = $resultado->fetch_assoc();
} else {
    die("Asignatura no encontrada");
}

if(isset($_POST['eliminar'])){
    $sql = "DELETE FROM asignaturas WHERE id='$id'";
    if($conexion->query($sql)){
        header("Location: asignaturas.php");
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
<title>Eliminar Asignatura</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin:0; padding:0; }
.content { display: flex; justify-content: center; align-items: flex-start; padding: 40px; }
.card { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); width: 600px; }

/* ===== Estilo morado para asignaturas ===== */
.card h2 { color: #6f42c1; }
.card p { color: #6f42c1; font-size: 16px; }
.card button { background: #dc3545; color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
.card button:hover { background: #c82333; }
.card a { color: #6f42c1; font-weight: bold; text-decoration: none; }
.card a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="content">
  <div class="card">
    <h2>🗑️ Eliminar Asignatura</h2>
    <p>¿Seguro que deseas eliminar la asignatura <strong><?php echo $asignatura['nombre']; ?></strong>?</p>
    <form method="POST">
      <button type="submit" name="eliminar">Sí, eliminar</button>
    </form>
    <p><a href="asignaturas.php">⬅️ Cancelar y volver</a></p>
  </div>
</div>
</body>
</html>
