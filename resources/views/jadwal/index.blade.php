@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 p-8">

    <!-- HEADER -->
    <div class="bg-white shadow-lg rounded-2xl p-6 mb-6 border-l-8 border-green-600">
        <h1 class="text-3xl font-bold text-green-700">
            📅 Jadwal Posyandu
        </h1>
        <p class="text-gray-500 mt-2">
            Daftar kegiatan dan jadwal posyandu terbaru
        </p>
    </div>

    <!-- TABLE CARD -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

        <table class="w-full">

            <thead class="bg-green-600 text-white">
                <tr>
                    <th class="p-4 text-left">Tanggal</th>
                    <th class="p-4 text-left">Lokasi</th>
                    <th class="p-4 text-left">Kegiatan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($jadwals as $j)
                <tr class="border-b hover:bg-green-50 transition duration-200">
                    <td class="p-4 font-semibold text-gray-700">
                        {{ $j->tanggal }}
                    </td>
                    <td class="p-4 text-gray-600">
                        📍 {{ $j->lokasi }}
                    </td>
                    <td class="p-4 text-gray-600">
                        💉 {{ $j->kegiatan }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center p-8 text-gray-400">
                        Belum ada data jadwal 😢
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>

    </div>

</div>

@endsection