<?php
include("../includes/auth.php");
include("../connection.php");
$where = "";
if(isset($_POST['fecha']) && $_POST['fecha']!=''){
  $fecha=$_POST['fecha'];
  $where = "WHERE fecha='$fecha'";
}
$result=mysqli_query($conn,"SELECT a.id, e.nombre, e.apellido, a.fecha, a.estado 
                             FROM asistencias a 
                             JOIN estudiantes e ON a.id_estudiante=e.id $where");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Listado de Asistencias</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

  <div class="max-w-6xl mx-auto mt-10 p-6">
    <div class="bg-white shadow-xl rounded-2xl p-6">
      <h2 class="text-2xl font-bold text-center text-indigo-600 mb-6">📋 Listado de Asistencias</h2>

      <!-- Filtro -->
      <form method="post" class="grid md:grid-cols-2 gap-4 mb-6">
        <div>
          <label for="fecha" class="block text-gray-700 mb-1">Filtrar por fecha:</label>
          <input type="date" id="fecha" name="fecha" 
                 class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>
        <div class="flex items-end">
          <input type="submit" value="Filtrar" 
                 class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-lg shadow-md transition">
        </div>
      </form>

      <!-- Tabla -->
      <div class="overflow-x-auto">
        <table class="w-full border-collapse bg-white shadow rounded-lg overflow-hidden">
          <thead>
            <tr class="bg-indigo-600 text-white">
              <th class="px-4 py-3 text-left">Nombre</th>
              <th class="px-4 py-3 text-left">Apellido</th>
              <th class="px-4 py-3 text-left">Fecha</th>
              <th class="px-4 py-3 text-left">Estado</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row=mysqli_fetch_assoc($result)){ ?>
            <tr class="border-b hover:bg-gray-50">
              <td class="px-4 py-3"><?php echo $row['nombre']; ?></td>
              <td class="px-4 py-3"><?php echo $row['apellido']; ?></td>
              <td class="px-4 py-3"><?php echo $row['fecha']; ?></td>
              <td class="px-4 py-3">
                <?php if($row['estado'] == 'Presente'){ ?>
                  <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-700 font-semibold">Presente</span>
                <?php } elseif($row['estado'] == 'Ausente'){ ?>
                  <span class="px-3 py-1 text-sm rounded-full bg-red-100 text-red-700 font-semibold">Ausente</span>
                <?php } else { ?>
                  <span class="px-3 py-1 text-sm rounded-full bg-gray-200 text-gray-700 font-semibold"><?php echo $row['estado']; ?></span>
                <?php } ?>
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>

      <!-- Botón volver -->
      <div class="mt-6 text-center">
        <a href="../bienvenido.php" 
           class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg shadow-md transition">
          ⬅ Volver
        </a>
      </div>
    </div>
  </div>

</body>
</html>
