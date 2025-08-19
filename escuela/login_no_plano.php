<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500">
  <div class="w-full max-w-4xl bg-white rounded-3xl shadow-2xl overflow-hidden">
    <div class="grid md:grid-cols-2 gap-0">
      
      <!-- Formulario -->
      <div class="p-10 flex flex-col justify-center">
        <h2 class="text-3xl font-bold text-gray-800 text-center mb-8">Iniciar Sesión</h2>
        <form action="validar.php" method="POST" class="space-y-6">
          <div>
            <input type="text" name="usuario" placeholder="Usuario" required
              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
          </div>
          <div>
            <input type="password" name="contraseña" placeholder="Contraseña" required
              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
          </div>
          <button type="submit"
            class="w-full bg-indigo-600 text-white py-3 rounded-xl font-semibold shadow-md hover:bg-indigo-700 transition">
            Ingresar
          </button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
