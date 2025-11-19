<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Hotel Manager</title>
  <!-- Tailwind CDN (quick dev) -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen text-gray-800">
  <nav class="bg-white shadow">
    <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
      <a href="{{ route('guests.index') }}" class="font-bold text-xl">Hotel Manager</a>
      <div class="space-x-3">
        <a href="{{ route('guests.index') }}" class="px-3 py-2 rounded hover:bg-gray-100">Clients</a>
        <a href="{{ route('rooms.index') }}" class="px-3 py-2 rounded hover:bg-gray-100">Rooms</a>
        <a href="{{ route('guests.create') }}" class="bg-indigo-600 text-white px-3 py-2 rounded">Add Client</a>
      </div>
    </div>
  </nav>

  <main class="max-w-6xl mx-auto p-4">
    @if(session('success'))
      <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div>
    @endif

    @yield('content')
  </main>

  <footer class="text-center text-sm text-gray-500 py-8">
    © {{ date('Y') }} Hotel Manager — Built with ❤️
  </footer>
</body>
</html>
