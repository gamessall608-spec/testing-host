<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Portofolio Saya</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white font-sans">
  <!-- Navbar -->
  <header class="fixed w-full bg-gray-900 shadow-lg z-50">
    <nav class="container mx-auto flex justify-between items-center py-4 px-6">
      <h1 class="text-2xl font-bold text-indigo-400">Portofolio</h1>
      <ul class="flex gap-6">
        <li><a href="#about" class="hover:text-indigo-400">Tentang</a></li>
        <li><a href="#biodata" class="hover:text-indigo-400">Biodata</a></li>
        <li><a href="#history" class="hover:text-indigo-400">Histori</a></li>
        <li><a href="#projects" class="hover:text-indigo-400">Projek</a></li>
        <li><a href="#contact" class="hover:text-indigo-400">Kontak</a></li>
      </ul>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="h-screen flex flex-col justify-center items-center text-center px-4">
    <img src="img.jpg" alt="profile" class="rounded-full w-44 h-44 shadow-xl border-4 border-indigo-500">
    <h2 class="mt-6 text-4xl md:text-5xl font-bold">Halo, Saya <span class="text-indigo-400"> kamu </span></h2>
    <p class="mt-4 text-lg text-gray-300 max-w-2xl">Seorang siswa dari jurusan PPLG bagian web developer yang suka membuat tampilan modern, interaktif, dan responsif.</p>
    <a href="#projects" class="mt-6 px-6 py-3 bg-indigo-500 hover:bg-indigo-600 rounded-full shadow-lg font-semibold">Lihat Projek</a>
  </section>

  <!-- About Section -->
  <section id="about" class="py-20 bg-gray-900 px-6">
    <div class="container mx-auto text-center">
      <h3 class="text-3xl font-bold mb-6 text-indigo-400">Tentang Saya</h3>
      <p class="text-gray-300 max-w-3xl mx-auto">
        Saya memiliki pengalaman dalam membuat website dengan teknologi modern. 
        Mengutamakan desain bersih, kecepatan, dan kemudahan digunakan. 
        Saya juga senang belajar hal baru untuk meningkatkan skill.
      </p>
    </div>
  </section>

  <!-- Biodata Section -->
  <section id="biodata" class="py-20 px-6">
    <div class="container mx-auto">
      <h3 class="text-3xl font-bold mb-12 text-center text-indigo-400">Biodata</h3>
      <div class="max-w-3xl mx-auto bg-gray-800 rounded-2xl shadow-lg p-8">
        <div class="flex flex-col md:flex-row gap-6 items-center">
          <img src="https://via.placeholder.com/200" alt="Foto Biodata" class="rounded-xl w-48 h-48 object-cover shadow-lg border-4 border-indigo-500">
          <ul class="text-gray-300 space-y-2">
            <li><span class="font-semibold text-white">Nama:</span> Nama Lengkap Kamu</li>
            <li><span class="font-semibold text-white">Tanggal Lahir:</span> 01 Januari 2000</li>
            <li><span class="font-semibold text-white">Alamat:</span> Kota, Provinsi, Indonesia</li>
            <li><span class="font-semibold text-white">Email:</span> emailkamu@example.com</li>
            <li><span class="font-semibold text-white">Telepon:</span> +62 812-3456-7890</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- History Section -->
  <section id="history" class="py-20 bg-gray-900 px-6">
    <div class="container mx-auto">
      <h3 class="text-3xl font-bold mb-12 text-center text-indigo-400">Histori / Timeline</h3>
      <div class="max-w-3xl mx-auto relative border-l-4 border-indigo-500 pl-6 space-y-8">
        <div>
          <h4 class="text-xl font-semibold">2022 - Sekarang</h4>
          <p class="text-gray-400">Bekerja sebagai Web Developer di Perusahaan ABC.</p>
        </div>
        <div>
          <h4 class="text-xl font-semibold">2020 - 2022</h4>
          <p class="text-gray-400">Freelancer, membuat berbagai website untuk klien.</p>
        </div>
        <div>
          <h4 class="text-xl font-semibold">2017 - 2020</h4>
          <p class="text-gray-400">Kuliah di Universitas XYZ, jurusan Informatika.</p>
        </div>
        <div>
          <h4 class="text-xl font-semibold">2014 - 2017</h4>
          <p class="text-gray-400">SMA Negeri 1 Kota Kamu, jurusan IPA.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Projects Section -->
  <section id="projects" class="py-20 px-6">
    <div class="container mx-auto">
      <h3 class="text-3xl font-bold mb-12 text-center text-indigo-400">Projek Saya</h3>
      <div class="grid md:grid-cols-3 gap-8">
        <!-- Card -->
        <div class="bg-gray-800 rounded-2xl shadow-lg overflow-hidden hover:scale-105 transition">
          <img src="https://via.placeholder.com/400x200" alt="Project 1" class="w-full">
          <div class="p-6">
            <h4 class="text-xl font-semibold mb-2">Projek 1</h4>
            <p class="text-gray-400 text-sm">Deskripsi singkat projek pertama.</p>
          </div>
        </div>
        <!-- Card -->
        <div class="bg-gray-800 rounded-2xl shadow-lg overflow-hidden hover:scale-105 transition">
          <img src="https://via.placeholder.com/400x200" alt="Project 2" class="w-full">
          <div class="p-6">
            <h4 class="text-xl font-semibold mb-2">Projek 2</h4>
            <p class="text-gray-400 text-sm">Deskripsi singkat projek kedua.</p>
          </div>
        </div>
        <!-- Card -->
        <div class="bg-gray-800 rounded-2xl shadow-lg overflow-hidden hover:scale-105 transition">
          <img src="https://via.placeholder.com/400x200" alt="Project 3" class="w-full">
          <div class="p-6">
            <h4 class="text-xl font-semibold mb-2">Projek 3</h4>
            <p class="text-gray-400 text-sm">Deskripsi singkat projek ketiga.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="py-20 bg-gray-900 px-6">
    <div class="container mx-auto text-center">
      <h3 class="text-3xl font-bold mb-6 text-indigo-400">Kontak Saya</h3>
      <p class="text-gray-300 mb-6">Ingin bekerja sama? Silakan hubungi saya lewat email di bawah ini.</p>
      <a href="mailto:emailkamu@example.com" class="px-8 py-3 bg-indigo-500 hover:bg-indigo-600 rounded-full shadow-lg font-semibold">Kirim Email</a>
    </div>
  </section>

  <!-- Footer -->
  <footer class="py-6 text-center bg-gray-950 text-gray-500 text-sm">
    © 2025 Nama Kamu. Dibuat dengan ❤️
  </footer>
</body>
</html>
