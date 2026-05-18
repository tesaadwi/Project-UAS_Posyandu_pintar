@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100 p-8 space-y-8">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-blue-500 to-cyan-500
        rounded-3xl shadow-lg p-8 text-white">

        <h1 class="text-4xl font-bold mb-2">
            Dashboard Kader 👩‍⚕️
        </h1>

        <p class="text-lg opacity-90">
            Kelola balita, pemeriksaan, jadwal posyandu, dan imunisasi
        </p>

    </div>

    <!-- STATISTIK -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-white rounded-2xl shadow-lg p-6">
            <p class="text-gray-500 font-semibold">Total Balita</p>
            <h2 class="text-4xl font-bold text-blue-600 mt-3">
                {{ $totalBalita }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6">
            <p class="text-gray-500 font-semibold">Total Pemeriksaan</p>
            <h2 class="text-4xl font-bold text-green-600 mt-3">
                {{ $totalPemeriksaan }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6">
            <p class="text-gray-500 font-semibold">Imunisasi</p>
            <h2 class="text-4xl font-bold text-purple-600 mt-3">
                {{ $totalImunisasi ?? 0 }}
            </h2>
        </div>

    </div>

    <!-- MENU CEPAT -->
    <div>

        <h2 class="text-2xl font-bold text-gray-700 mb-5">
            Menu Cepat
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-6">

            <!-- BALITA -->
            <div class="bg-white rounded-3xl shadow-lg p-8 hover:shadow-2xl transition">

                <div class="text-6xl mb-4">🧒</div>

                <h3 class="text-2xl font-bold mb-2">Balita</h3>

                <p class="text-gray-500 mb-6">
                    Kelola data balita posyandu
                </p>

                <a href="{{ route('balita.index') }}"
                   class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl">
                    Lihat Data
                </a>

            </div>

            <!-- PEMERIKSAAN -->
            <div class="bg-white rounded-3xl shadow-lg p-8 hover:shadow-2xl transition">

                <div class="text-6xl mb-4">🩺</div>

                <h3 class="text-2xl font-bold mb-2">Pemeriksaan</h3>

                <p class="text-gray-500 mb-6">
                    Input pemeriksaan balita
                </p>

                <a href="{{ route('kader.pemeriksaan.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl">
                    Tambah Data
                </a>

            </div>

            <!-- JADWAL -->
            <div class="bg-white rounded-3xl shadow-lg p-8 hover:shadow-2xl transition">

                <div class="text-6xl mb-4">📅</div>

                <h3 class="text-2xl font-bold mb-2">Jadwal</h3>

                <p class="text-gray-500 mb-6">
                    Kelola jadwal posyandu
                </p>

                <a href="{{ route('kader.jadwal.index') }}"
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-3 rounded-xl">
                    Kelola
                </a>

            </div>

            <!-- IMUNISASI -->
            <div class="bg-white rounded-3xl shadow-lg p-8 hover:shadow-2xl transition">

                <div class="text-6xl mb-4">💉</div>

                <h3 class="text-2xl font-bold mb-2">Imunisasi</h3>

                <p class="text-gray-500 mb-6">
                    Input data imunisasi
                </p>

                <a href="{{ route('kader.imunisasi.create') }}"
                   class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-3 rounded-xl">
                    Input
                </a>

            </div>

            <!-- LAPORAN BULANAN (REPLACE ARTIKEL) -->
            <div class="bg-white rounded-3xl shadow-lg p-8 hover:shadow-2xl transition">

                <div class="text-6xl mb-4">📊</div>

                <h3 class="text-2xl font-bold mb-2">Laporan Bulanan</h3>

                <p class="text-gray-500 mb-6">
                    Rekap data posyandu per bulan
                </p>

                <a href="{{ route('kader.laporan.bulanan') }}"
                class="bg-pink-600 hover:bg-pink-700 text-white px-5 py-3 rounded-xl">
                    Lihat
                </a>

            </div>

        </div>

    </div>

</div>

@endsection