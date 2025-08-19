<?php
include("../includes/auth.php");
include("../connection.php");

if(isset($_POST['submit'])){
  $fecha=$_POST['fecha'];
  foreach($_POST['estado'] as $id_estudiante=>$estado){
    $sql="INSERT INTO asistencias(id_estudiante,fecha,estado) VALUES($id_estudiante,'$fecha','$estado')";
    mysqli_query($conn,$sql);
  }
  echo "<div class='w-full text-center bg-green-100 text-green-800 py-3 rounded-lg mb-4 font-semibold'>✅ Asistencia guardada correctamente.</div>";
}

$result=mysqli_query($conn,"SELECT * FROM estudiantes");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Tomar Asistencia</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

  <div class="max-w-5xl mx-auto mt-10 p-6">
    <div class="bg-white shadow-xl rounded-2xl p-8">
      <h2 class="text-2xl font-bold text-center text-indigo-600 mb-6">📝 Tomar Asistencia</h2>

      <form method="post" class="space-y-6">
        <!-- Fecha -->
        <div>
          <label for="fecha" class="block text-gray-700 font-semibold mb-1">Fecha:</label>
          <input type="date" id="fecha" name="fecha" required
                 class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        <!-- Tabla -->
        <div class="overflow-x-auto">
          <table class="w-full border-collapse bg-white shadow rounded-lg overflow-hidden">
            <thead>
              <tr class="bg-indigo-600 text-white text-left">
                <th class="px-4 py-3">Nombre</th>
                <th class="px-4 py-3">Apellido</th>
                <th class="px-4 py-3">Estado</th>
              </tr>
            </thead>
            <tbody>
              <?php while($row=mysqli_fetch_assoc($result)){ ?>
              <tr class="border-b hover:bg-gray-50">
                <td class="px-4 py-3"><?php echo $row['nombre']; ?></td>
                <td class="px-4 py-3"><?php echo $row['apellido']; ?></td>
                <td class="px-4 py-3">
                  <select name="estado[<?php echo $row['id']; ?>]" 
                          class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                    <option value="Presente">✅ Presente</option>
                    <option value="Ausente">❌ Ausente</option>
                  </select>
                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>

        <!-- Botones -->
        <div class="flex flex-col sm:flex-row gap-4 justify-between">
          <input type="submit" name="submit" value="💾 Guardar Asistencia" 
                 class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded-lg shadow-md transition">
          
          <a href="../bienvenido.php" 
             class="w-full sm:w-auto bg-gray-600 hover:bg-gray-700 text-white font-semibold px-6 py-2 rounded-lg shadow-md text-center transition">
            ⬅ Volver
          </a>
        </div>
      </form>
    </div>
  </div>

</body>
</html>
