@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-pink-400 to-blue-500 text-white p-6 rounded-2xl shadow-lg mb-6">
        <h1 class="text-3xl font-bold">📅 Jadwal Posyandu</h1>
        <p class="text-sm mt-1 opacity-90">
            Informasi jadwal kegiatan posyandu terbaru
        </p>
    </div>

    <!-- LIST JADWAL -->
    <div class="space-y-4">

        @forelse($jadwals as $j)
            <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition border-l-4 border-pink-400">

                <!-- TANGGAL -->
                <p class="text-sm text-gray-500">
                    📆 {{ $j->tanggal }}
                </p>

                <!-- LOKASI -->
                <p class="font-semibold text-lg text-gray-800 mt-1">
                    📍 {{ $j->lokasi }}
                </p>

                <!-- KEGIATAN -->
                <p class="text-gray-600 mt-2">
                    {{ $j->kegiatan }}
                </p>

                <!-- BADGE -->
                <div class="mt-3">
                    <span class="text-xs bg-gradient-to-r from-pink-100 to-blue-100 text-pink-600 px-3 py-1 rounded-full">
                        Jadwal Aktif
                    </span>
                </div>

            </div>
        @empty
            <div class="bg-white p-6 rounded-2xl shadow text-center">
                <p class="text-gray-400">
                    Belum ada jadwal posyandu.
                </p>
            </div>
        @endforelse

    </div>

</div>
@endsection