<?php
include("../includes/auth.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Estudiante</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

  <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6">
    <!-- Encabezado -->
    <div class="bg-blue-600 text-white text-center py-3 rounded-lg mb-6">
      <h4 class="text-xl font-bold">➕ Agregar Estudiante</h4>
    </div>

    <!-- Formulario -->
    <form action="" method="post" class="space-y-4">
      
      <div>
        <label class="block text-gray-700 font-medium mb-1">Nombre</label>
        <input type="text" name="nombre" required
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">Apellido</label>
        <input type="text" name="apellido" required
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">Grado</label>
        <input type="text" name="grado" required
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">Sección</label>
        <input type="text" name="seccion" required
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
      </div>

      <button type="submit" name="submit" 
              class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-lg shadow-md transition">
        💾 Guardar
      </button>
    </form>
  </div>

</body>
</html>

<?php
if(isset($_POST['submit'])){
  include("../connection.php");
  $nombre=$_POST['nombre'];
  $apellido=$_POST['apellido'];
  $grado=$_POST['grado'];
  $seccion=$_POST['seccion'];
  $sql="INSERT INTO estudiantes(nombre,apellido,grado,seccion) VALUES('$nombre','$apellido','$grado','$seccion')";
  mysqli_query($conn,$sql);
  header("Location: index.php");
}
?>
