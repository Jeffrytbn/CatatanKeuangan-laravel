<!doctype html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'CatatanKeuangan Laravel' }}</title>
  <link rel="icon" href="{{ asset('logo.png') }}" type="image/png">


  <!-- Tailwind CDN (dev-only) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config = { theme:{ extend:{ colors:{ primary:'#2563eb'} } }};</script>

  <!-- Alpine.js (komponen kecil) -->
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- ApexCharts (untuk home) -->
  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

  <style>
    /* scrollbar halus */
    ::-webkit-scrollbar{width:10px;height:10px}
    ::-webkit-scrollbar-thumb{background:#e5e7eb;border-radius:9999px}
    .container-narrow{max-width:1100px}
  </style>
</head>
<body class="bg-gray-50 text-slate-800">
  <!-- NAV -->
  <header class="bg-white sticky top-0 z-50 shadow-sm">
    <nav class="container mx-auto container-narrow px-4 py-3 flex items-center justify-between">
      <a href="{{ route('app.home') }}" class="font-semibold text-lg tracking-tight">
        <span class="text-primary">Catatan</span>Keuangan
      </a>

      <ul class="hidden md:flex items-center gap-6 text-sm">
        <li><a href="{{ route('app.home') }}" class="hover:text-primary {{ request()->routeIs('app.home')?'text-primary font-medium':'' }}">Home</a></li>
        <li><a href="{{ route('app.finance') }}" class="hover:text-primary {{ request()->routeIs('app.finance*')?'text-primary font-medium':'' }}">Keuangan</a></li>
        <li><a href="{{ route('auth.logout') }}" class="text-rose-600 hover:text-rose-700">Logout</a></li>
      </ul>

      <button class="md:hidden p-2 rounded hover:bg-gray-100" x-data @click="$refs.menu.classList.toggle('hidden')">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
    </nav>
    <div class="md:hidden border-t" x-ref="menu">
      <div class="container mx-auto container-narrow px-4 py-3 grid gap-3 text-sm">
        <a href="{{ route('app.home') }}" class="hover:text-primary">Home</a>
        <a href="{{ route('app.finance') }}" class="hover:text-primary">Keuangan</a>
        <a href="{{ route('auth.logout') }}" class="text-rose-600 hover:text-rose-700">Logout</a>
      </div>
    </div>
  </header>

  <!-- MAIN -->
  <main class="container mx-auto container-narrow px-4 py-8">
    @yield('content')
  </main>

  <!-- Flash success via SweetAlert -->
  @if(session('success'))
  <script>
    Swal.fire({icon:'success',title:'Berhasil',text:@json(session('success')),timer:1600,showConfirmButton:false})
  </script>
  @endif
  @if($errors->any())
  <script>
    Swal.fire({icon:'error',title:'Gagal',html:`{!! implode('<br>', $errors->all()) !!}`})
  </script>
  @endif
</body>
</html>
