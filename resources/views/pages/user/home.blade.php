@extends('layouts.user')

@section('title', 'Library App - Home')

@section('content')
<!-- Hero -->
<section class="relative bg-cover bg-center h-[80vh] flex items-center justify-center" style="background-image: url('https://images.unsplash.com/photo-1512820790803-83ca734da794');">
  <div class="absolute inset-0 bg-pink-900 opacity-50"></div>
  <div class="relative z-10 text-center text-white max-w-xl px-4">
    <h1 class="text-3xl md:text-4xl font-bold mb-4">Selamat Datang di Perpustakaan Kami</h1>
    <p class="text-base mb-6">Jelajahi koleksi buku terbaik dari berbagai genre, khususnya novel-novel Indonesia yang memukau.</p>
    <a href="#" class="px-6 py-3 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition shadow-lg">Lihat Koleksi Buku</a>
  </div>
</section>

<!-- Welcome Section -->
<section class="bg-pink-50 py-12 px-4">
  <div class="max-w-xl mx-auto flex flex-col items-center text-center gap-6">
    <div class="w-20 h-20 bg-pink-100 rounded-full flex items-center justify-center">
      <img src="https://cdn-icons-png.freepik.com/512/15772/15772135.png" alt="Book Image" class="w-12" />
    </div>
    <h2 class="text-2xl font-bold text-pink-800">SELAMAT DATANG DI PERPUSTAKAAN</h2>
    <p class="text-gray-700">Temukan novel-novel Indonesia terbaik yang akan membawa Anda dalam petualangan membaca tak terlupakan.</p>
    <button class="px-6 py-3 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition shadow-md">
      Jelajahi Buku
    </button>
  </div>
</section>

<!-- Featured Books -->
<section class="py-16 px-6 bg-white">
  <h2 class="text-center text-3xl font-bold text-pink-800 mb-4">Novel Indonesia Unggulan</h2>
  <p class="text-center text-gray-600 mb-10 max-w-2xl mx-auto">Karya sastra terbaik dari penulis-penulis Indonesia</p>
  <div class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
    <!-- Book Cards -->
    <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition duration-300 border border-pink-100">
     
      <h3 class="mt-4 font-bold text-gray-800">Laskar Pelangi</h3>
      <p class="text-sm text-gray-600 mt-1">Andrea Hirata</p>
      <a href="#" class="mt-4 inline-block px-4 py-2 bg-pink-500 text-white rounded-lg text-sm hover:bg-pink-600 transition">Lihat Detail</a>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition duration-300 border border-pink-100">
    
      <h3 class="mt-4 font-bold text-gray-800">Sang Pemimpi</h3>
      <p class="text-sm text-gray-600 mt-1">Andrea Hirata</p>
      <a href="#" class="mt-4 inline-block px-4 py-2 bg-pink-500 text-white rounded-lg text-sm hover:bg-pink-600 transition">Lihat Detail</a>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition duration-300 border border-pink-100">
    
      <h3 class="mt-4 font-bold text-gray-800">Bumi Manusia</h3>
      <p class="text-sm text-gray-600 mt-1">Pramoedya Ananta Toer</p>
      <a href="#" class="mt-4 inline-block px-4 py-2 bg-pink-500 text-white rounded-lg text-sm hover:bg-pink-600 transition">Lihat Detail</a>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition duration-300 border border-pink-100">
     
      <h3 class="mt-4 font-bold text-gray-800">Negeri 5 Menara</h3>
      <p class="text-sm text-gray-600 mt-1">Ahmad Fuadi</p>
      <a href="#" class="mt-4 inline-block px-4 py-2 bg-pink-500 text-white rounded-lg text-sm hover:bg-pink-600 transition">Lihat Detail</a>
    </div>
  </div>
</section>

<!-- Book Categories -->
<section class="py-16 px-6 bg-pink-50">
  <h2 class="text-center text-3xl font-bold text-pink-800 mb-4">Kategori Buku</h2>
  <p class="text-center text-gray-600 mb-10 max-w-2xl mx-auto">Temukan buku favorit Anda berdasarkan kategori</p>
  <div class="max-w-6xl mx-auto grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
    <div class="bg-white p-6 rounded-xl shadow text-center hover:bg-pink-100 transition duration-300 group border border-pink-200">
      <div class="w-12 h-12 bg-pink-500 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition duration-300">
        <i class="fas fa-book text-white"></i>
      </div>
      <p class="font-semibold text-gray-800">Fiksi</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow text-center hover:bg-pink-100 transition duration-300 group border border-pink-200">
      <div class="w-12 h-12 bg-pink-500 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition duration-300">
        <i class="fas fa-heart text-white"></i>
      </div>
      <p class="font-semibold text-gray-800">Romantis</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow text-center hover:bg-pink-100 transition duration-300 group border border-pink-200">
      <div class="w-12 h-12 bg-pink-500 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition duration-300">
        <i class="fas fa-history text-white"></i>
      </div>
      <p class="font-semibold text-gray-800">Sejarah</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow text-center hover:bg-pink-100 transition duration-300 group border border-pink-200">
      <div class="w-12 h-12 bg-pink-500 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition duration-300">
        <i class="fas fa-laugh text-white"></i>
      </div>
      <p class="font-semibold text-gray-800">Komedi</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow text-center hover:bg-pink-100 transition duration-300 group border border-pink-200">
      <div class="w-12 h-12 bg-pink-500 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition duration-300">
        <i class="fas fa-brain text-white"></i>
      </div>
      <p class="font-semibold text-gray-800">Psikologi</p>
    </div>
  </div>
</section>

<!-- Additional Books Section -->
<section class="py-16 px-6 bg-white">
  <h2 class="text-center text-3xl font-bold text-pink-800 mb-4">Novel Indonesia Lainnya</h2>
  <p class="text-center text-gray-600 mb-10 max-w-2xl mx-auto">Koleksi lengkap novel-novel terbaik Indonesia</p>
  <div class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
    <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition duration-300 border border-pink-100">
    
      <h3 class="mt-4 font-bold text-gray-800">Ronggeng Dukuh Paruk</h3>
      <p class="text-sm text-gray-600 mt-1">Ahmad Tohari</p>
      <a href="#" class="mt-4 inline-block px-4 py-2 bg-pink-500 text-white rounded-lg text-sm hover:bg-pink-600 transition">Lihat Detail</a>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition duration-300 border border-pink-100">
    
      <h3 class="mt-4 font-bold text-gray-800">Pulang</h3>
      <p class="text-sm text-gray-600 mt-1">Leila S. Chudori</p>
      <a href="#" class="mt-4 inline-block px-4 py-2 bg-pink-500 text-white rounded-lg text-sm hover:bg-pink-600 transition">Lihat Detail</a>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition duration-300 border border-pink-100">
     
      <h3 class="mt-4 font-bold text-gray-800">Perahu Kertas</h3>
      <p class="text-sm text-gray-600 mt-1">Dee Lestari</p>
      <a href="#" class="mt-4 inline-block px-4 py-2 bg-pink-500 text-white rounded-lg text-sm hover:bg-pink-600 transition">Lihat Detail</a>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition duration-300 border border-pink-100">
      
      <h3 class="mt-4 font-bold text-gray-800">Padang Bulan</h3>
      <p class="text-sm text-gray-600 mt-1">Andrea Hirata</p>
      <a href="#" class="mt-4 inline-block px-4 py-2 bg-pink-500 text-white rounded-lg text-sm hover:bg-pink-600 transition">Lihat Detail</a>
    </div>
  </div>
</section>
@endsection