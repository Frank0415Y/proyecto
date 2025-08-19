<?php
include("../includes/auth.php");
include("../connection.php");
$id=$_GET['id'];
$result=mysqli_query($conn,"SELECT * FROM estudiantes WHERE id=$id");
$row=mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Estudiante</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

  <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl p-8">
    <h2 class="text-2xl font-bold text-center text-yellow-600 mb-6">✏ Editar Estudiante</h2>

    <form action="actualizar.php" method="post" class="space-y-5">
      <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

      <div>
        <label class="block text-gray-700 mb-1">Nombre</label>
        <input type="text" name="nombre" value="<?php echo $row['nombre']; ?>" required
               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-yellow-500 focus:outline-none">
      </div>

      <div>
        <label class="block text-gray-700 mb-1">Apellido</label>
        <input type="text" name="apellido" value="<?php echo $row['apellido']; ?>" required
               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-yellow-500 focus:outline-none">
      </div>

      <div>
        <label class="block text-gray-700 mb-1">Grado</label>
        <input type="text" name="grado" value="<?php echo $row['grado']; ?>" required
               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-yellow-500 focus:outline-none">
      </div>

      <div>
        <label class="block text-gray-700 mb-1">Sección</label>
        <input type="text" name="seccion" value="<?php echo $row['seccion']; ?>" required
               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-yellow-500 focus:outline-none">
      </div>

      <button type="submit" 
              class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 rounded-lg shadow-md transition">
        Actualizar
      </button>
    </form>
  </div>

</body>
</html>
