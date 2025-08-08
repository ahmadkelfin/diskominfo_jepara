<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DISKOMINFO JEPARA Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  </head>
  <body class="bg-gray-100 font-sans">
    <!-- Navbar -->
    <header class="bg-white shadow-md">
      <div class="container mx-auto px-4 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <img src="{{ asset('images/logo dinas.png') }}" alt="logo dinas" width="40">
          <h1 class="text-xl font-semibold text-blue-800">DISKOMINFO JEPARA</h1>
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
        <p class="text-lg mb-6">Dinas Komunikasi dan Informatika Kota JEPARA</p>
        <a href="#" class="bg-white text-blue-800 font-semibold px-6 py-2 rounded hover:bg-gray-200 transition">Lihat Informasi</a>
      </div>
    </section>

<section class="py-16 bg-white">
  <div class="max-w-4xl mx-auto text-center px-4">
    <h2 class="text-3xl font-bold text-gray-800 mb-4">
      Layanan Diskominfo
    </h2>
    <main class="container mx-auto px-4 py-12">
      <div class="grid md:grid-cols-3 gap-8">
        <div class="bg-white p-6 shadow rounded">
          <h3 class="text-xl font-semibold mb-2 text-blue-700">Berita Terbaru</h3>
          <p class="text-gray-700">Update informasi terbaru seputar kegiatan DISKOMINFO JEPARA.</p>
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
    </p>
  </div>
</section>

<section class="py-10 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-8">BERITA TERBARU</h2>
        <div class="grid md:grid-cols-3 gap-6">

            <!-- Card 1 -->
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <img src="https://via.placeholder.com/400x250" alt="Berita 1" class="w-full h-48 object-cover">
                <div class="p-5">
                    <h3 class="text-blue-600 font-semibold text-lg mb-2">Berita Terbaru</h3>
                    <p class="text-gray-600 text-sm">Update informasi terbaru seputar kegiatan DISKOMINFO JEPARA.</p>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <img src="https://via.placeholder.com/400x250" alt="Berita 2" class="w-full h-48 object-cover">
                <div class="p-5">
                    <h3 class="text-blue-600 font-semibold text-lg mb-2">Berita Terbaru</h3>
                    <p class="text-gray-600 text-sm">Berbagai layanan yang dapat diakses masyarakat secara digital.</p>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <img src="https://via.placeholder.com/400x250" alt="Berita 3" class="w-full h-48 object-cover">
                <div class="p-5">
                    <h3 class="text-blue-600 font-semibold text-lg mb-2">Berita Terbaru</h3>
                    <p class="text-gray-600 text-sm">Silakan hubungi kami jika membutuhkan informasi atau bantuan lebih lanjut.</p>
                </div>
            </div>

        </div>
    </div>
</section>

  
    <!-- Footer -->
    <footer class="bg-white border-t mt-12 py-4">
      <div class="container mx-auto px-4 text-center text-sm text-gray-600">
        &copy; 2025 Dinas Komunikasi dan Informatika Kota JEPARA. All rights reserved.
      </div>
    </footer>
  </body>
</html>
 


    