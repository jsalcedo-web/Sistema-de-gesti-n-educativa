<!-- sidebar_docente.php -->
<style>
/* ===== Fuente y estilo general ===== */
body {
  font-family: 'Segoe UI', Arial, sans-serif;
  background: #f4f6f9;
  margin: 0;
  padding: 0;
  color: #333;
}

/* ===== Sidebar Docente ===== */
.sidebar {
  position: fixed;
  top: 0; left: 0;
  width: 220px;
  height: 100%;
  background: #28a745; /* Verde docente */
  color: #fff;
  display: flex;
  flex-direction: column;
  padding: 20px;
}
.sidebar h2 {
  text-align: center;
  margin-bottom: 20px;
  font-size: 22px;
  font-weight: bold;
}
.sidebar a {
  color: #fff;
  text-decoration: none;
  padding: 10px;
  margin: 5px 0;
  border-radius: 4px;
  display: block;
  font-size: 15px;
}
.sidebar a:hover {
  background: #218838;
}
.logout {
  margin-top: auto;
  padding: 10px;
  background: #dc3545;
  color: #fff;
  text-align: center;
  border-radius: 4px;
  text-decoration: none;
  font-weight: bold;
}
.logout:hover { background: #c82333; }

/* ===== Panel derecho ===== */
.content {
  margin-left: 240px; /* ancho del sidebar */
  padding: 40px;
}
.card {
  background: #fff;
  padding: 30px;
  border-radius: 8px;
  box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
  width: 700px;
}
.card h2 {
  color: #20c997;
  font-size: 20px;
  margin-bottom: 20px;
}
form { display: flex; flex-direction: column; }
form input {
  margin-bottom: 10px;
  padding: 10px;
  border: 1px solid #20c997;
  border-radius: 4px;
  width: 100%;
  font-size: 14px;
  color: #20c997;
}
form input::placeholder { color: #20c997; opacity: 0.8; }
form button {
  background: #20c997;
  color: #fff;
  border: none;
  padding: 10px 20px;
  border-radius: 4px;
  cursor: pointer;
  font-size: 15px;
  font-weight: bold;
}
form button:hover { background: #17a589; }
.card a { color: #20c997; font-weight: bold; text-decoration: none; }
.card a:hover { text-decoration: underline; }
.card table { width: 100%; border-collapse: collapse; margin-top: 20px; }
.card table th {
  background: #20c997;
  color: #fff;
  padding: 10px;
  font-size: 14px;
}
.card table td {
  border: 1px solid #ddd;
  padding: 8px;
  text-align: center;
  font-size: 13px;
}
</style>

<div class="sidebar">
  <h2>Menú Docente</h2>
  <a href="notas.php">📝 Notas</a>
  <a href="docente_asistencias.php">📅 Asistencias</a>
  <a href="docente_reportes.php">📊 Reportes</a>
  <a class="logout" href="logout.php">❌ Cerrar Sesión</a>
</div>
