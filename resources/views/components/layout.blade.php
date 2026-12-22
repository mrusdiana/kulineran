<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hackuliner</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Nunito', 'sans-serif'] },
          colors: {
            cream: '#FAF6F0',
            navy: '#1B2438',
            'navy-light': '#26324C',
            amber: '#F59E0B',
            coral: '#F97316',
            sand: '#E8E0D5'
          }
        }
      }
    }
  </script>
</head>
<body class="bg-cream text-navy min-h-screen flex flex-col">

  <!-- Navbar -->
  <x-navbar/>

  <!-- Main Content -->
  <main class="max-w-6xl w-full mx-auto px-5 py-8 flex-1">
    <!-- Toast / Flash Message (Optional) -->
    {{-- <div class="mb-6 px-5 py-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center justify-between">
      <span>Resep berhasil ditambahkan ke koleksi!</span>
      <button type="button" class="text-emerald-600 hover:text-emerald-900">&times;</button>
    </div> --}}
    {{ $slot }}
    <!-- SLOT KONTEN HALAMAN -->
  </main>

  <footer class="border-t border-sand py-6 text-center text-xs font-semibold text-navy/60">
    &copy; 2026 Hackuliner — Koleksi Resep Nusantara
  </footer>
</body>
</html>