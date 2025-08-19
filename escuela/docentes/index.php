<?php
include("../includes/auth.php");
include("../connection.php");
$result = mysqli_query($conn,"SELECT * FROM docentes");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Docentes</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
  <div class="max-w-6xl mx-auto p-6">
    <div class="bg-white rounded-2xl shadow-lg p-6">
      <h2 class="text-2xl font-bold text-center mb-6">📋 Docentes</h2>

      <div class="flex flex-col sm:flex-row justify-between gap-3 mb-6">
        <a href="insertar_crud.php" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg shadow-md transition">
          ➕ Agregar Docente
        </a>
        <a href="../bienvenido.php" class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg shadow-md transition">
          ⬅ Volver
        </a>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full border-collapse bg-white shadow rounded-xl">
          <thead>
            <tr class="bg-gray-800 text-white">
              <th class="px-4 py-3 text-left">ID</th>
              <th class="px-4 py-3 text-left">Nombre</th>
              <th class="px-4 py-3 text-left">Apellido</th>
              <th class="px-4 py-3 text-left">Email</th>
              <th class="px-4 py-3 text-left">Teléfono</th>
              <th class="px-4 py-3 text-center">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row=mysqli_fetch_assoc($result)){ ?>
            <tr class="border-b hover:bg-gray-50">
              <td class="px-4 py-3"><?php echo $row['id']; ?></td>
              <td class="px-4 py-3"><?php echo $row['nombre']; ?></td>
              <td class="px-4 py-3"><?php echo $row['apellido']; ?></td>
              <td class="px-4 py-3"><?php echo $row['email']; ?></td>
              <td class="px-4 py-3"><?php echo $row['telefono']; ?></td>
              <td class="px-4 py-3 text-center space-x-2">
                <a href="editar.php?id=<?php echo $row['id']; ?>" 
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-lg text-sm">
                   ✏ Editar
                </a>
                <a href="eliminar.php?id=<?php echo $row['id']; ?>" 
                   class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg text-sm">
                   🗑 Eliminar
                </a>
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
