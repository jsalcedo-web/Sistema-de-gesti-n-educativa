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

if(isset($_POST['actualizar'])){
    $nombre = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';

    $sql = "UPDATE asignaturas SET nombre='$nombre', descripcion='$descripcion' WHERE id='$id'";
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
<title>Editar Asignatura</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin:0; padding:0; }
.content { display: flex; justify-content: center; align-items: flex-start; padding: 40px; }
.card { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); width: 600px; }

/* ===== Estilo morado para asignaturas ===== */
.card h2 { color: #6f42c1; }
.card input { border: 1px solid #6f42c1; padding: 10px; border-radius: 4px; margin-bottom: 10px; width: 100%; color: #6f42c1; }
.card input::placeholder { color: #6f42c1; opacity: 0.8; }
.card button { background: #6f42c1; color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
.card button:hover { background: #5a32a3; }
.card a { color: #6f42c1; font-weight: bold; text-decoration: none; }
.card a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="content">
  <div class="card">
    <h2>✏️ Editar Asignatura</h2>
    <form method="POST">
      <input type="text" name="nombre" value="<?php echo $asignatura['nombre']; ?>" placeholder="Nombre de la asignatura" required>
      <input type="text" name="descripcion" value="<?php echo $asignatura['descripcion']; ?>" placeholder="Descripción">
      <button type="submit" name="actualizar">Actualizar</button>
    </form>
    <p><a href="asignaturas.php">⬅️ Volver a Asignaturas</a></p>
  </div>
</div>
</body>
</html>
