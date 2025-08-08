<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DISKOMINFO Semarang Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  </head>
  <body class="bg-gray-100 font-sans">
    <!-- Navbar -->
    <header class="bg-white shadow-md">
      <div class="container mx-auto px-4 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <img src="/logo.png" alt="Logo" class="w-10 h-10" />
          <h1 class="text-xl font-semibold text-blue-800">DISKOMINFO Semarang</h1>
        </div>
        <nav class="hidden md:flex gap-6 text-gray-700">
          <a href="#" class="hover:text-blue-600">Beranda</a>
          <a href="#" class="hover:text-blue-600">Berita</a>
          <a href="#" class="hover:text-blue-600">Layanan</a>
          <a href="#" class="hover:text-blue-600">Kontak</a>
        </nav>
      </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-blue-800 text-white py-16">
      <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4">Selamat Datang di Website Resmi</h2>
        <p class="text-lg mb-6">Dinas Komunikasi dan Informatika Kota Semarang</p>
        <a href="#" class="bg-white text-blue-800 font-semibold px-6 py-2 rounded hover:bg-gray-200 transition">Lihat Informasi</a>
      </div>
    </section>

    <!-- Konten utama -->
    <main class="container mx-auto px-4 py-12">
      <div class="grid md:grid-cols-3 gap-8">
        <div class="bg-white p-6 shadow rounded">
          <h3 class="text-xl font-semibold mb-2 text-blue-700">Berita Terbaru</h3>
          <p class="text-gray-700">Update informasi terbaru seputar kegiatan DISKOMINFO Semarang.</p>
        </div>
        <div class="bg-white p-6 shadow rounded">
          <h3 class="text-xl font-semibold mb-2 text-blue-700">Layanan Publik</h3>
          <p class="text-gray-700">Berbagai layanan yang dapat diakses masyarakat secara digital.</p>
        </div>
        <div class="bg-white p-6 shadow rounded">
          <h3 class="text-xl font-semibold mb-2 text-blue-700">Hubungi Kami</h3>
          <p class="text-gray-700">Silakan hubungi kami jika membutuhkan informasi atau bantuan lebih lanjut.</p>
        </div>
      </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t mt-12 py-4">
      <div class="container mx-auto px-4 text-center text-sm text-gray-600">
        &copy; 2025 Dinas Komunikasi dan Informatika Kota Semarang. All rights reserved.
      </div>
    </footer>
  </body>
</html>
