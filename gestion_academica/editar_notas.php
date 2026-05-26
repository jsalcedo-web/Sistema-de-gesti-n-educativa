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

if(isset($_POST['actualizar'])){
    $estudiante_id = $_POST['estudiante_id'] ?? '';
    $asignatura_id = $_POST['asignatura_id'] ?? '';
    $calificacion = $_POST['calificacion'] ?? '';

    $sql = "UPDATE notas SET estudiante_id='$estudiante_id', asignatura_id='$asignatura_id', calificacion='$calificacion' WHERE id='$id'";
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
<title>Editar Nota</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin:0; padding:0; }
.content { display: flex; justify-content: center; align-items: flex-start; padding: 40px; }
.card { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); width: 600px; }

/* ===== Estilo azul celeste para notas ===== */
.card h2 { color: #17a2b8; }
.card input { border: 1px solid #17a2b8; padding: 10px; border-radius: 4px; margin-bottom: 10px; width: 100%; color: #17a2b8; }
.card input::placeholder { color: #17a2b8; opacity: 0.8; }
.card button { background: #17a2b8; color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
.card button:hover { background: #117a8b; }
.card a { color: #17a2b8; font-weight: bold; text-decoration: none; }
.card a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="content">
  <div class="card">
    <h2>✏️ Editar Nota</h2>
    <form method="POST">
      <input type="number" name="estudiante_id" value="<?php echo $nota['estudiante_id']; ?>" placeholder="ID Estudiante" required>
      <input type="number" name="asignatura_id" value="<?php echo $nota['asignatura_id']; ?>" placeholder="ID Asignatura" required>
      <input type="text" name="calificacion" value="<?php echo $nota['calificacion']; ?>" placeholder="Calificación" required>
      <button type="submit" name="actualizar">Actualizar</button>
    </form>
    <p><a href="notas.php">⬅️ Volver a Notas</a></p>
  </div>
</div>
</body>
</html>
