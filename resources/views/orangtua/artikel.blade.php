@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-pink-400 to-blue-500 text-white p-6 rounded-2xl shadow-lg mb-6">
        <h2 class="text-2xl font-bold">📰 Artikel Kesehatan</h2>
        <p class="text-sm opacity-90 mt-1">
            Informasi penting untuk kesehatan dan tumbuh kembang anak
        </p>
    </div>

    <!-- ARTIKEL -->
    <div class="grid md:grid-cols-2 gap-6">

        <!-- CARD 1 -->
        <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition border-l-4 border-pink-400">
            <h3 class="font-bold text-lg text-gray-800">
                🍎 Gizi Seimbang untuk Balita
            </h3>
            <p class="text-gray-600 text-sm mt-2">
                Pastikan anak mendapatkan makanan bergizi setiap hari untuk pertumbuhan optimal.
            </p>
        </div>

        <!-- CARD 2 -->
        <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition border-l-4 border-blue-400">
            <h3 class="font-bold text-lg text-gray-800">
                💉 Pentingnya Imunisasi
            </h3>
            <p class="text-gray-600 text-sm mt-2">
                Imunisasi membantu melindungi anak dari penyakit berbahaya.
            </p>
        </div>

        <!-- CARD 3 -->
        <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition border-l-4 border-purple-400">
            <h3 class="font-bold text-lg text-gray-800">
                📏 Pantau Tumbuh Kembang
            </h3>
            <p class="text-gray-600 text-sm mt-2">
                Rutin cek berat dan tinggi badan anak setiap bulan di posyandu.
            </p>
        </div>

    </div>

</div>
@endsection