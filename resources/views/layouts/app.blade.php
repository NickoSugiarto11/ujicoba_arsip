<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Arsip App</title>
  <!-- Tailwind CDN (quick) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://unpkg.com/flowbite@1.6.5/dist/flowbite.min.css" />
</head>
<body class="bg-gray-100 min-h-screen">
  <nav class="bg-white shadow">
    <div class="max-w-7xl mx-auto px-4">
      <div class="flex justify-between h-16">
        <div class="flex">
          <a href="{{ route('dashboard') }}" class="flex items-center px-3 text-xl font-semibold">Arsip-App</a>
          <div class="hidden sm:-my-px sm:ml-6 sm:flex sm:space-x-8">
            <a href="{{ route('documents.index') }}" class="inline-flex items-center px-1 pt-1 text-sm">Dokumen</a>
            <a href="{{ route('categories.index') }}" class="inline-flex items-center px-1 pt-1 text-sm">Kategori</a>
          </div>
        </div>
        <div class="flex items-center">
          @auth
            <span class="mr-3">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form method="POST" action="{{ route('logout') }}">@csrf <button class="btn">Logout</button></form>
          @else
            <a href="{{ route('login') }}">Login</a>
          @endauth
        </div>
      </div>
    </div>
  </nav>

  <main class="py-6">
    <div class="max-w-7xl mx-auto px-4">
      @if(session('success'))
      <div class="mb-4 p-4 bg-green-100 border border-green-200 text-green-800 rounded">{{ session('success') }}</div>
      @endif

      @yield('content')
    </div>
  </main>

  <script src="https://unpkg.com/flowbite@1.6.5/dist/flowbite.js"></script>
</body>
</html>
