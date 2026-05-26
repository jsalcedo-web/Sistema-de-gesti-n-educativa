<?php
include("sidebar.php");
$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

$id = $_GET['id'] ?? null;
if(!$id){ die("ID de nota no especificado"); }

$sql = "SELECT * FROM notas WHERE id='$id'";
$resultado = $conexion->query($sql);

if($resultado && $resultado->num_rows > 0){
    $nota = $resultado->fetch_assoc();
} else {
    die("Nota no encontrada");
}

if(isset($_POST['eliminar'])){
    $sql = "DELETE FROM notas WHERE id='$id'";
    if($conexion->query($sql)){
        header("Location: notas.php");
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
<title>Eliminar Nota</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin:0; padding:0; }
.content { display: flex; justify-content: center; align-items: flex-start; padding: 40px; }
.card { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); width: 600px; }

/* ===== Estilo azul celeste para notas ===== */
.card h2 { color: #17a2b8; }
.card p { color: #17a2b8; font-size: 16px; }
.card button { background: #dc3545; color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
.card button:hover { background: #c82333; }
.card a { color: #17a2b8; font-weight: bold; text-decoration: none; }
.card a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="content">
  <div class="card">
    <h2>🗑️ Eliminar Nota</h2>
    <p>¿Seguro que deseas eliminar la nota del estudiante <strong><?php echo $nota['estudiante_id']; ?></strong> en la asignatura <strong><?php echo $nota['asignatura_id']; ?></strong>?</p>
    <form method="POST">
      <button type="submit" name="eliminar">Sí, eliminar</button>
    </form>
    <p><a href="notas.php">⬅️ Cancelar y volver</a></p>
  </div>
</div>
</body>
</html>
