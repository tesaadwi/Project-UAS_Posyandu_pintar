@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen">

    <!-- HEADER CARD -->
    <div class="bg-gradient-to-r from-pink-400 to-blue-500 text-white p-6 rounded-2xl shadow-lg mb-6">
        <h1 class="text-3xl font-bold">
            🏠 Dashboard Orang Tua
        </h1>
        <p class="text-sm mt-1 opacity-90">
            Pantau kesehatan dan perkembangan anak Anda
        </p>
    </div>

    <!-- CARD STATS -->
    <div class="grid md:grid-cols-3 gap-6 mb-6">

        <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition">
            <p class="text-gray-500 text-sm">Jumlah Anak</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">
                {{ $balita ? 1 : 0 }}
            </h2>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition">
            <p class="text-gray-500 text-sm">Jadwal Besok</p>
            <h2 class="text-3xl font-bold text-blue-600 mt-2">
                {{ $jadwalBesok->count() }}
            </h2>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition">
            <p class="text-gray-500 text-sm">Riwayat Pemeriksaan</p>
            <h2 class="text-3xl font-bold text-purple-600 mt-2">
                {{ $riwayat->count() }}
            </h2>
        </div>

    </div>

    <!-- DATA ANAK -->
    <div class="bg-white p-6 rounded-2xl shadow">

        <h2 class="text-lg font-semibold mb-4 text-gray-700">
            👶 Data Anak
        </h2>

        @if($balita)
            <div class="flex items-center justify-between border-b pb-3">
                <div>
                    <p class="font-semibold text-gray-800 text-lg">
                        {{ $balita->nama }}
                    </p>
                    <p class="text-sm text-gray-500">
                        {{ $balita->jenis_kelamin }} • {{ $balita->tanggal_lahir }}
                    </p>
                </div>

                <span class="text-xs bg-green-100 text-green-600 px-3 py-1 rounded-full">
                    Aktif
                </span>
            </div>
        @else
            <div class="text-center py-6">
                <p class="text-gray-400">
                    Belum ada data anak.
                </p>
            </div>
        @endif

    </div>

</div>
@endsection