<?php
$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

// Usuarios de prueba
$usuarios = [
    ["Administrador", "admin", "admin123", "admin"],
    ["Carlos Pérez", "docente1", "doc123", "docente"],
    ["Josda", "estudiante1", "est123", "estudiante"],
    ["María López", "estudiante2", "est456", "estudiante"]
];

foreach($usuarios as $u){
    $nombre = $u[0];
    $usuario = $u[1];
    $contraseña = password_hash($u[2], PASSWORD_BCRYPT);
    $rol = $u[3];

    $sql = "INSERT INTO usuarios (nombre, usuario, contraseña, rol) 
            VALUES ('$nombre','$usuario','$contraseña','$rol')";
    if($conexion->query($sql)){
        echo "✅ Usuario $usuario insertado correctamente<br>";
    } else {
        echo "❌ Error insertando $usuario: ".$conexion->error."<br>";
    }
}
?>



