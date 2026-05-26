<div class="sidebar">
  <h2>Menú</h2>
  <ul>
    <li><a href="estudiantes.php">Estudiantes</a></li>
    <li><a href="docentes.php">Docentes</a></li>
    <li><a href="cursos.php">Cursos</a></li>
    <li><a href="asignaturas.php">Asignaturas</a></li>
    <li><a href="notas.php">Notas</a></li>
    <li><a href="asistencias.php">Asistencias</a></li>
    <li><a href="reportes.php">Reportes</a></li>
  </ul>

  <!-- Botones especiales -->
  <div class="sidebar-buttons">
    <a href="admin_panel.php" class="btn inicio">🏠 Ir al Inicio</a>
    <a href="logout.php" class="btn salir">❌ Cerrar Sesión</a>
  </div>
</div>

<style>
.sidebar {
  position: fixed;
  top: 0; left: 0;
  width: 220px; height: 100%;
  background: #343a40;
  padding: 20px;
}
.sidebar h2 { color: #fff; margin-bottom: 20px; }
.sidebar ul { list-style: none; padding: 0; }
.sidebar ul li { margin: 10px 0; }
.sidebar ul li a { color: #fff; text-decoration: none; }
.sidebar ul li a:hover { text-decoration: underline; }

.sidebar-buttons {
  margin-top: 30px;
  display: flex;
  flex-direction: column;
  gap: 10px;
}
.btn {
  display: block;
  text-align: center;
  padding: 10px;
  border-radius: 4px;
  font-weight: bold;
  text-decoration: none;
}
.btn.inicio { background: #ffc107; color: #000; }
.btn.inicio:hover { background: #e0a800; }
.btn.salir { background: #dc3545; color: #fff; }
.btn.salir:hover { background: #bd2130; }
</style>

