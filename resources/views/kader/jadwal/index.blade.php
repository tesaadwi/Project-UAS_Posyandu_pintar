@extends('layouts.app')

@section('content')
<div class="p-6 bg-gradient-to-br from-orange-50 via-red-50 to-orange-100 min-h-screen">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-orange-700">
                📅 Jadwal Posyandu
            </h1>
            <p class="text-sm text-gray-500">
                Kelola jadwal kegiatan posyandu dengan mudah
            </p>
        </div>

        <a href="{{ route('kader.jadwal.create') }}"
           class="bg-gradient-to-r from-orange-500 to-red-500 text-white px-5 py-2 rounded-xl shadow-md hover:from-orange-600 hover:to-red-600 transition">
            + Tambah Jadwal
        </a>
    </div>

    <!-- CARD TABLE -->
    <div class="bg-white/80 backdrop-blur-md shadow-xl rounded-2xl overflow-hidden border border-orange-100">

        <table class="w-full text-sm">

            <thead class="bg-gradient-to-r from-orange-500 to-red-500 text-white">
                <tr>
                    <th class="p-4 text-left">No</th>
                    <th class="p-4 text-left">Tanggal</th>
                    <th class="p-4 text-left">Lokasi</th>
                    <th class="p-4 text-left">Kegiatan</th>
                    <th class="p-4 text-left">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-orange-100">

                @forelse($jadwals as $index => $j)
                <tr class="hover:bg-orange-50 transition">

                    <td class="p-4 font-semibold text-gray-700">
                        {{ $index + 1 }}
                    </td>

                    <td class="p-4 text-gray-700">
                        {{ \Carbon\Carbon::parse($j->tanggal)->format('d-m-Y') }}
                    </td>

                    <td class="p-4 font-medium text-gray-800">
                        {{ $j->lokasi }}
                    </td>

                    <td class="p-4 text-gray-600">
                        {{ $j->kegiatan }}
                    </td>

                    <td class="p-4">
                        <div class="flex gap-2">

                            <!-- EDIT -->
                            <a href="{{ route('kader.jadwal.edit', $j->id) }}"
                               class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg shadow transition">
                                Edit
                            </a>

                            <!-- DELETE -->
                            <form action="{{ route('kader.jadwal.destroy', $j->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin mau hapus jadwal ini?')">
                                @csrf
                                @method('DELETE')

                                <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg shadow transition">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-6 text-center text-gray-500">
                        Belum ada data jadwal posyandu
                    </td>
                </tr>
                @endforelse

            </tbody>

        </table>

    </div>
</div>
@endsection