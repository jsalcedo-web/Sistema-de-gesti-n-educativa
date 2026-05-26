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

// Actualizar estudiante
if(isset($_POST['actualizar'])){
    $nombre = $_POST['nombre'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $grado  = $_POST['grado'] ?? '';

    $sql = "UPDATE estudiantes SET nombre='$nombre', correo='$correo', grado='$grado' WHERE id='$id'";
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
<title>Editar Estudiante</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin:0; padding:0; }
.content { display: flex; justify-content: center; align-items: flex-start; padding: 40px; }
.card { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); width: 600px; }

/* ===== Estilo azul igual que estudiantes ===== */
.card h2 { color: #007BFF; }
.card input { border: 1px solid #007BFF; padding: 10px; border-radius: 4px; margin-bottom: 10px; width: 100%; color: #007BFF; }
.card input::placeholder { color: #007BFF; opacity: 0.8; }
.card button { background: #007BFF; color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
.card button:hover { background: #0056b3; }
.card a { color: #007BFF; font-weight: bold; text-decoration: none; }
.card a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="content">
  <div class="card">
    <h2>✏️ Editar Estudiante</h2>
    <form method="POST">
      <input type="text" name="nombre" value="<?php echo $estudiante['nombre']; ?>" placeholder="Nombre completo" required>
      <input type="email" name="correo" value="<?php echo $estudiante['correo']; ?>" placeholder="Correo electrónico" required>
      <input type="text" name="grado" value="<?php echo $estudiante['grado']; ?>" placeholder="Grado" required>
      <button type="submit" name="actualizar">Actualizar</button>
    </form>
    <p><a href="estudiantes.php">⬅️ Volver a Estudiantes</a></p>
  </div>
</div>
</body>
</html>

