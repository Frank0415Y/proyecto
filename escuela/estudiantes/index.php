<?php
include("../includes/auth.php");
include("../connection.php");
$result = mysqli_query($conn,"SELECT * FROM estudiantes");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Estudiantes</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

  <div class="w-full max-w-5xl bg-white rounded-2xl shadow-xl p-6">
    <h2 class="text-3xl font-bold text-center text-blue-600 mb-6">Estudiantes</h2>

    <!-- Botones de acción -->
    <div class="flex justify-between mb-6">
      <a href="insertar_crud.php" 
         class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow transition">
         Agregar Estudiante
      </a>
      <a href="../bienvenido.php" 
         class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow transition">
        ⬅ Volver
      </a>
    </div>

    <!-- Tabla -->
    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-blue-600 text-white">
          <tr>
            <th class="px-4 py-2 text-left">ID</th>
            <th class="px-4 py-2 text-left">Nombre</th>
            <th class="px-4 py-2 text-left">Apellido</th>
            <th class="px-4 py-2 text-left">Grado</th>
            <th class="px-4 py-2 text-left">Sección</th>
            <th class="px-4 py-2 text-center">Acciones</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <?php while($row=mysqli_fetch_assoc($result)){ ?>
          <tr class="hover:bg-gray-100">
            <td class="px-4 py-2"><?php echo $row['id']; ?></td>
            <td class="px-4 py-2"><?php echo $row['nombre']; ?></td>
            <td class="px-4 py-2"><?php echo $row['apellido']; ?></td>
            <td class="px-4 py-2"><?php echo $row['grado']; ?></td>
            <td class="px-4 py-2"><?php echo $row['seccion']; ?></td>
            <td class="px-4 py-2 text-center space-x-2">
              <a href="editar.php?id=<?php echo $row['id']; ?>" 
                 class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-md text-sm shadow transition">
                 ✏ Editar
              </a>
              <a href="eliminar.php?id=<?php echo $row['id']; ?>" 
                 class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-sm shadow transition">
                 🗑 Eliminar
              </a>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
