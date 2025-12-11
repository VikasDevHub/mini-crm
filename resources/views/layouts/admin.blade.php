<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Contacts')</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">
  <div class="flex min-h-screen">
    <aside class="w-64 bg-black text-white p-4">
      <div class="text-xl font-semibold">Contacts</div>
      <nav class="mt-4">
        <a href="{{ route('contacts.index') }}" class="block py-2">All Contacts</a>
        <a href="{{ route('custom-fields.index') }}" class="block py-2">Custom Fields</a>
      </nav>
    </aside>
    <div class="flex-1">
      <header class="sticky top-0 bg-white shadow p-4 flex justify-between">
        <div class="flex items-center gap-4"><button id="toggleSidebar">☰</button><h1>@yield('page-title')</h1></div>
      </header>
      <main class="p-6">@yield('content')</main>
    </div>
  </div>
  @stack('scripts')
</body>
</html>
