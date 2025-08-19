<?php
include("../includes/auth.php");
include("../connection.php");
$id=$_GET['id'];
$result=mysqli_query($conn,"SELECT * FROM docentes WHERE id=$id");
$row=mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Docente</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

  <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl p-8">
    <h2 class="text-2xl font-bold text-center text-indigo-600 mb-6">✏ Editar Docente</h2>

    <form action="actualizar.php" method="post" class="space-y-5">
      <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

      <div>
        <label class="block text-gray-700 mb-1">Nombre</label>
        <input type="text" name="nombre" value="<?php echo $row['nombre']; ?>" 
               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none" required>
      </div>

      <div>
        <label class="block text-gray-700 mb-1">Apellido</label>
        <input type="text" name="apellido" value="<?php echo $row['apellido']; ?>" 
               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none" required>
      </div>

      <div>
        <label class="block text-gray-700 mb-1">Email</label>
        <input type="email" name="email" value="<?php echo $row['email']; ?>" 
               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none" required>
      </div>

      <div>
        <label class="block text-gray-700 mb-1">Teléfono</label>
        <input type="text" name="telefono" value="<?php echo $row['telefono']; ?>" 
               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none" required>
      </div>

      <button type="submit" 
              class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-lg shadow-md transition">
        Actualizar
      </button>
    </form>
  </div>

</body>
</html>
