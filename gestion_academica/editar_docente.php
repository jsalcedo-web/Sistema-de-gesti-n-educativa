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

// Obtener asignatura actual del docente
$sqlAsig = "SELECT id, nombre FROM asignaturas WHERE docente_id='$id'";
$resAsig = $conexion->query($sqlAsig);
$asignaturaActual = $resAsig->fetch_assoc();

// Actualizar docente
if(isset($_POST['actualizar'])){
    $nombre = $_POST['nombre'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $especialidad = $_POST['especialidad'] ?? '';
    $asignatura_id = $_POST['asignatura_id'] ?? 0;

    $sql = "UPDATE docentes SET nombre='$nombre', correo='$correo', especialidad='$especialidad' WHERE id='$id'";
    if($conexion->query($sql)){
        // Actualizar asignatura vinculada
        if($asignatura_id > 0){
            // Primero liberar la asignatura anterior
            $conexion->query("UPDATE asignaturas SET docente_id = NULL WHERE docente_id = $id");
            // Luego asignar la nueva
            $conexion->query("UPDATE asignaturas SET docente_id = $id WHERE id = $asignatura_id");
        }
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
<title>Editar Docente</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin:0; padding:0; }
.content { display: flex; justify-content: center; align-items: flex-start; padding: 40px; }
.card { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); width: 600px; }

/* ===== Estilo verde igual que docentes ===== */
.card h2 { color: #28a745; }
.card input, .card select { border: 1px solid #28a745; padding: 10px; border-radius: 4px; margin-bottom: 10px; width: 100%; color: #28a745; }
.card input::placeholder { color: #28a745; opacity: 0.8; }
.card button { background: #28a745; color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
.card button:hover { background: #1e7e34; }
.card a { color: #28a745; font-weight: bold; text-decoration: none; }
.card a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="content">
  <div class="card">
    <h2>✏️ Editar Docente</h2>
    <form method="POST">
      <input type="text" name="nombre" value="<?php echo $docente['nombre']; ?>" placeholder="Nombre completo" required>
      <input type="email" name="correo" value="<?php echo $docente['correo']; ?>" placeholder="Correo electrónico" required>
      <input type="text" name="especialidad" value="<?php echo $docente['especialidad']; ?>" placeholder="Especialidad" required>
      
      <!-- Nuevo campo: asignatura -->
      <select name="asignatura_id" required>
        <option value="">-- Selecciona asignatura --</option>
        <?php
        $res = $conexion->query("SELECT id, nombre FROM asignaturas");
        while($fila = $res->fetch_assoc()){
            $selected = ($asignaturaActual && $fila['id'] == $asignaturaActual['id']) ? "selected" : "";
            echo "<option value='".$fila['id']."' $selected>".$fila['nombre']."</option>";
        }
        ?>
      </select>

      <button type="submit" name="actualizar">Actualizar</button>
    </form>
    <p><a href="docentes.php">⬅️ Volver a Docentes</a></p>
  </div>
</div>
</body>
</html>



