<?php
include("sidebar.php");
$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

$id = $_GET['id'] ?? null;
if(!$id){ die("ID de asistencia no especificado"); }

$sql = "SELECT * FROM asistencias WHERE id='$id'";
$resultado = $conexion->query($sql);

if($resultado && $resultado->num_rows > 0){
    $asistencia = $resultado->fetch_assoc();
} else {
    die("Asistencia no encontrada");
}

if(isset($_POST['actualizar'])){
    $estudiante_id = $_POST['estudiante_id'] ?? '';
    $fecha = $_POST['fecha'] ?? '';
    $estado = $_POST['estado'] ?? '';

    $sql = "UPDATE asistencias SET estudiante_id='$estudiante_id', fecha='$fecha', estado='$estado' WHERE id='$id'";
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
<title>Editar Asistencia</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin:0; padding:0; }
.content { display: flex; justify-content: center; align-items: flex-start; padding: 40px; }
.card { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); width: 600px; }

/* ===== Estilo amarillo para asistencias ===== */
.card h2 { color: #ffc107; }
.card input { border: 1px solid #ffc107; padding: 10px; border-radius: 4px; margin-bottom: 10px; width: 100%; color: #ffc107; }
.card input::placeholder { color: #ffc107; opacity: 0.8; }
.card button { background: #ffc107; color: #000; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
.card button:hover { background: #e0a800; }
.card a { color: #ffc107; font-weight: bold; text-decoration: none; }
.card a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="content">
  <div class="card">
    <h2>✏️ Editar Asistencia</h2>
    <form method="POST">
      <input type="number" name="estudiante_id" value="<?php echo $asistencia['estudiante_id']; ?>" placeholder="ID Estudiante" required>
      <input type="date" name="fecha" value="<?php echo $asistencia['fecha']; ?>" required>
      <input type="text" name="estado" value="<?php echo $asistencia['estado']; ?>" placeholder="Estado (Presente/Ausente/Tarde)" required>
      <button type="submit" name="actualizar">Actualizar</button>
    </form>
    <p><a href="asistencias.php">⬅️ Volver a Asistencias</a></p>
  </div>
</div>
</body>
</html>
