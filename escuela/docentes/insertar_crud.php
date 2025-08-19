<?php
include("../includes/auth.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Docente</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

  <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl p-8">
    <h2 class="text-2xl font-bold text-center text-green-600 mb-6">➕ Agregar Docente</h2>

    <form action="" method="post" class="space-y-5">
      <div>
        <label class="block text-gray-700 mb-1">Nombre</label>
        <input type="text" name="nombre" required
               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none">
      </div>

      <div>
        <label class="block text-gray-700 mb-1">Apellido</label>
        <input type="text" name="apellido" required
               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none">
      </div>

      <div>
        <label class="block text-gray-700 mb-1">Email</label>
        <input type="email" name="email" required
               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none">
      </div>

      <div>
        <label class="block text-gray-700 mb-1">Teléfono</label>
        <input type="text" name="telefono" required
               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none">
      </div>

      <button type="submit" name="submit"
              class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded-lg shadow-md transition">
        Guardar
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
  $email=$_POST['email'];
  $telefono=$_POST['telefono'];
  $sql="INSERT INTO docentes(nombre,apellido,email,telefono) VALUES('$nombre','$apellido','$email','$telefono')";
  mysqli_query($conn,$sql);
  header("Location: index.php");
}
?>
