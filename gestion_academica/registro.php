<?php
$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

if(isset($_POST['registrar'])){
    $usuario = $_POST['usuario'];
    $contraseña = password_hash($_POST['contraseña'], PASSWORD_DEFAULT);
    $rol = "Estudiante"; // por defecto, solo estudiantes

    $sql = "INSERT INTO usuarios (usuario, contraseña, rol) VALUES ('$usuario','$contraseña','$rol')";
    if($conexion->query($sql)){
        echo "Usuario registrado correctamente";
    } else {
        echo "Error: ".$conexion->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Registro</title></head>
<body>
<h2>Registro de Estudiante</h2>
<form method="POST">
  <input type="text" name="usuario" placeholder="Usuario" required><br>
  <input type="password" name="contraseña" placeholder="Contraseña" required><br>
  <button type="submit" name="registrar">Registrar</button>
</form>
</body>
</html>
