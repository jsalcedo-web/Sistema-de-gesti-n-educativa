<?php
session_start();
$conexion = new mysqli("localhost","root","","gestion_academica");
if ($conexion->connect_error) { die("Error: ".$conexion->connect_error); }

if(isset($_POST['ingresar'])){
    $usuario = trim($_POST['usuario']);
    $contraseña = $_POST['contraseña'];

    // Buscar en la columna "usuario" con consulta preparada
    $sql = "SELECT * FROM usuarios WHERE usuario = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if($resultado && $resultado->num_rows > 0){
        $fila = $resultado->fetch_assoc();

        // Verificar contraseña encriptada con bcrypt
        if(password_verify($contraseña, $fila['contraseña'])){
            $_SESSION['usuario'] = $fila['usuario'];
            $_SESSION['rol'] = strtolower($fila['rol']); // normalizamos a minúscula
            $_SESSION['id'] = $fila['id']; // útil para filtrar datos por usuario

            // Redirección según rol
            switch($_SESSION['rol']){
                case "admin":
                    header("Location: admin_panel.php");
                    break;
                case "docente":
                    header("Location: docente_panel.php");
                    break;
                case "estudiante":
                    header("Location: estudiantes_panel.php");
                    break;
                default:
                    $error = "Rol no reconocido";
            }
            exit();
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Usuario no encontrado";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login Sistema Académico</title>
<style>
body {
  font-family: 'Segoe UI', sans-serif;
  background: #f4f6f9;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}
.card {
  background: #fff;
  padding: 30px;
  border-radius: 8px;
  box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
  width: 300px;
}
h1 {
  text-align: center;
  color: #007bff; /* azul profesional */
  margin-bottom: 10px;
}
h2 {
  text-align: center;
  color: #343a40;
}
form input {
  width: 100%;
  margin: 10px 0;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 4px;
}
.password-container {
  position: relative;
}
.password-container input {
  width: 100%;
  padding-right: 40px;
}
.password-container span {
  position: absolute;
  right: 10px;
  top: 12px;
  cursor: pointer;
  font-size: 18px;
}
button {
  width: 100%;
  padding: 10px;
  background: #343a40;
  color: #fff;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
button:hover {
  background: #212529;
}
.error {
  color: red;
  text-align: center;
}
</style>
</head>
<body>
<div class="card">
  <!-- Nuevo encabezado -->
  <h1>Sistema Académico</h1>
  <h2>Login</h2>
  <form method="POST">
    <input type="text" name="usuario" placeholder="Usuario" required>
    <div class="password-container">
      <input type="password" id="contraseña" name="contraseña" placeholder="Contraseña" required>
      <span onclick="togglePassword()">👁️</span>
    </div>
    <button type="submit" name="ingresar">Ingresar</button>
  </form>
  <?php if(isset($error)){ echo "<p class='error'>$error</p>"; } ?>
</div>

<script>
function togglePassword() {
  const campo = document.getElementById("contraseña");
  campo.type = (campo.type === "password") ? "text" : "password";
}
</script>
</body>
</html>









