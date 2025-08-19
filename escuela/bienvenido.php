<?php
include("includes/auth.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Bienvenido</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center">

<!-- Navbar -->
<nav class="bg-white shadow-md w-full px-6 py-3 flex justify-between items-center sticky top-0 z-50">
  <!-- Logo -->
  <a href="#" class="flex items-center gap-2">
    <img src="https://cdn-icons-png.flaticon.com/512/906/906343.png" alt="Logo" class="h-10">
    <span class="font-bold text-lg">Sistema Escolar</span>
  </a>

  <!-- Usuario -->
  <div class="relative">
    <button onclick="toggleMenu()" class="flex items-center gap-2 border px-3 py-2 rounded-lg text-blue-600 hover:bg-blue-50 transition">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A8 8 0 1118.88 6.196 8 8 0 015.12 17.804z" />
      </svg>
      <?php echo $_SESSION['usuario']; ?>
      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.08 1.04l-4.25 4.25a.75.75 0 01-1.08 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
      </svg>
    </button>
    <!-- Dropdown -->
    <ul id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white shadow-lg rounded-lg border z-50">
      <li class="px-4 py-2 text-gray-600">Rol: <?php echo $_SESSION['rol']; ?></li>
      <li><hr class="border-gray-200"></li>
      <li>
        <a href="logout.php" class="flex items-center gap-2 px-4 py-2 text-red-600 hover:bg-red-50 rounded-b-lg">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m0-12V5" />
          </svg>
          Cerrar sesión
        </a>
      </li>
    </ul>
  </div>
</nav>

<!-- Contenido principal centrado -->
<main class="flex-1 w-full max-w-4xl mt-10 px-6 text-center">
  <h1 class="text-3xl font-bold mb-4">Bienvenido, 
    <span class="text-blue-600"><?php echo $_SESSION['usuario']; ?></span>
  </h1>
  <p class="text-xl mb-8">Tu rol actual es: 
    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
      <?php echo $_SESSION['rol']; ?>
    </span>
  </p>

  <!-- Opciones estilo "tiles" -->
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 justify-items-center">
    <?php if($_SESSION['rol'] == 'admin'){ ?>
      <a href="docentes/index.php" class="flex flex-col items-center bg-white border rounded-lg shadow-md px-6 py-6 hover:shadow-lg transition w-48">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-blue-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2h5" />
          <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" />
        </svg>
        <span class="font-semibold text-gray-700">Gestionar Docentes</span>
      </a>
    <?php } ?>

    <a href="estudiantes/index.php" class="flex flex-col items-center bg-white border rounded-lg shadow-md px-6 py-6 hover:shadow-lg transition w-48">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-green-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
      </svg>
      <span class="font-semibold text-gray-700">Gestionar Estudiantes</span>
    </a>

    <a href="asistencias/tomar.php" class="flex flex-col items-center bg-white border rounded-lg shadow-md px-6 py-6 hover:shadow-lg transition w-48">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-yellow-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
      </svg>
      <span class="font-semibold text-gray-700">Tomar Asistencia</span>
    </a>

    <a href="asistencias/listar.php" class="flex flex-col items-center bg-white border rounded-lg shadow-md px-6 py-6 hover:shadow-lg transition w-48">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-red-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
      </svg>
      <span class="font-semibold text-gray-700">Asistencias</span>
    </a>
  </div>
</main>

<script>
  function toggleMenu() {
    document.getElementById('userMenu').classList.toggle('hidden');
  }
</script>

</body>
</html>
