<?php
include("sidebar.php");
$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

$id = $_GET['id'] ?? null;
if(!$id){ die("ID de curso no especificado"); }

$sql = "SELECT * FROM cursos WHERE id='$id'";
$resultado = $conexion->query($sql);

if($resultado && $resultado->num_rows > 0){
    $curso = $resultado->fetch_assoc();
} else {
    die("Curso no encontrado");
}

if(isset($_POST['actualizar'])){
    $nombre = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';

    $sql = "UPDATE cursos SET nombre='$nombre', descripcion='$descripcion' WHERE id='$id'";
    if($conexion->query($sql)){
        header("Location: cursos.php");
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
<title>Editar Curso</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin:0; padding:0; }
.content { display: flex; justify-content: center; align-items: flex-start; padding: 40px; }
.card { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); width: 600px; }

/* ===== Estilo naranja para cursos ===== */
.card h2 { color: #fd7e14; }
.card input { border: 1px solid #fd7e14; padding: 10px; border-radius: 4px; margin-bottom: 10px; width: 100%; color: #fd7e14; }
.card input::placeholder { color: #fd7e14; opacity: 0.8; }
.card button { background: #fd7e14; color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
.card button:hover { background: #e8590c; }
.card a { color: #fd7e14; font-weight: bold; text-decoration: none; }
.card a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="content">
  <div class="card">
    <h2>✏️ Editar Curso</h2>
    <form method="POST">
      <input type="text" name="nombre" value="<?php echo $curso['nombre']; ?>" placeholder="Nombre del curso" required>
      <input type="text" name="descripcion" value="<?php echo $curso['descripcion']; ?>" placeholder="Descripción">
      <button type="submit" name="actualizar">Actualizar</button>
    </form>
    <p><a href="cursos.php">⬅️ Volver a Cursos</a></p>
  </div>
</div>
</body>
</html>
