<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

// Guardar nota
if(isset($_POST['guardar'])){
    $estudiante_id = $_POST['estudiante_id'] ?? '';
    $asignatura_id = $_POST['asignatura_id'] ?? '';
    $nota  = $_POST['nota'] ?? '';

    $sql = "INSERT INTO notas (estudiante_id, asignatura_id, nota) 
            VALUES ('$estudiante_id','$asignatura_id','$nota')";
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
<title>Gestión de Notas</title>
<link rel="stylesheet" href="estilos.css"> <!-- tu CSS general -->
</head>
<body>

<?php
// Sidebar según rol
if($_SESSION['rol'] == "admin"){
    include 'sidebar_admin.php';   // menú completo oscuro
    echo "<div class='content'><h1>Panel Administrativo</h1>";
} elseif($_SESSION['rol'] == "docente"){
    include 'sidebar_docente.php'; // menú verde exclusivo
    echo "<div class='content'><h1>Panel Docente</h1>";
}
?>

  <div class="card">
    <h2>📝 Gestión de Notas</h2>
    <form method="POST">
      <input type="text" name="estudiante_id" placeholder="ID del estudiante" required>
      <input type="text" name="asignatura_id" placeholder="ID de la asignatura" required>
      <input type="text" name="nota" placeholder="Nota" required>
      <button type="submit" name="guardar">Guardar</button>
    </form>

    <table>
      <tr>
        <th>ID</th>
        <th>Estudiante</th>
        <th>Asignatura</th>
        <th>Nota</th>
        <th>Acciones</th>
      </tr>
      <?php
      $sql = "SELECT * FROM notas";
      $resultado = $conexion->query($sql);
      while($fila = $resultado->fetch_assoc()){
          echo "<tr>
                  <td>".$fila['id']."</td>
                  <td>".$fila['estudiante_id']."</td>
                  <td>".$fila['asignatura_id']."</td>
                  <td>".$fila['nota']."</td>
                  <td>
                    <a href='editar_nota.php?id=".$fila['id']."'>✏️ Editar</a> |
                    <a href='eliminar_nota.php?id=".$fila['id']."'>🗑️ Eliminar</a>
                  </td>
                </tr>";
      }
      ?>
    </table>
  </div>
</div>

</body>
</html>




