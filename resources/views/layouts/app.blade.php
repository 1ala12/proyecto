<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') | La Vida Gatuna</title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Estilos personalizados -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bg-amber-50 text-gray-800 font-sans">

  <!-- Encabezado -->
  <header class="flex justify-between items-center bg-amber-200 px-6 py-4 sombra sticky top-0 z-50">
    <div class="flex items-center space-x-3">
      <img src="https://cdn-icons-png.flaticon.com/256/6988/6988878.png" alt="Logo" class="w-12">
      <h1 class="text-2xl font-bold text-amber-900">La Vida Gatuna</h1>
    </div>
    <nav>
      <ul class="flex space-x-6 font-semibold">
        <li><a href="{{ route('index') }}" class="{{ request()->routeIs('index') ? 'text-amber-800 border-b-2 border-amber-800 pb-1' : 'hover:text-amber-700' }}">Inicio</a></li>
        <li><a href="{{ route('productos') }}" class="{{ request()->routeIs('productos') ? 'text-amber-800 border-b-2 border-amber-800 pb-1' : 'hover:text-amber-700' }}">Productos</a></li>
        <li><a href="{{ route('sobre-mi-gato') }}" class="{{ request()->routeIs('sobre-mi-gato') ? 'text-amber-800 border-b-2 border-amber-800 pb-1' : 'hover:text-amber-700' }}">Sobre mi gato</a></li>
        <li><a href="{{ route('razas') }}" class="{{ request()->routeIs('razas') ? 'text-amber-800 border-b-2 border-amber-800 pb-1' : 'hover:text-amber-700' }}">Razas</a></li>
      </ul>
    </nav>
  </header>

  <!-- Contenido dinámico -->
  <main>
    @yield('content')
  </main>

  <!-- Pie de página -->
  <footer class="bg-amber-200 text-center py-5 mt-10 sombra">
    <p class="font-medium text-amber-800">© 2025 La Vida Gatuna — Amor, cuidado y compañía</p>
  </footer>

  @stack('scripts')
</body>
</html>

