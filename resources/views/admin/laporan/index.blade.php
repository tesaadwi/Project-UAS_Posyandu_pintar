@extends('layouts.app')

@section('content')
<div class="p-6">

    <!-- HEADER -->
    <div class="mb-6">
        <h2 class="text-3xl font-extrabold text-gray-800">
            📊 Laporan Data Balita
        </h2>
        <p class="text-gray-500 mt-1">
            Filter dan cetak data berdasarkan tanggal
        </p>
    </div>

    <!-- FILTER CARD -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-6 border-l-8 border-yellow-400">

        <form method="GET" class="grid md:grid-cols-3 gap-4 items-end">

            <div>
                <label class="text-sm font-semibold text-gray-600">Tanggal Awal</label>
                <input type="date" name="start_date"
                    value="{{ request('start_date') }}"
                    class="w-full mt-1 border rounded-xl p-3 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400">
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-600">Tanggal Akhir</label>
                <input type="date" name="end_date"
                    value="{{ request('end_date') }}"
                    class="w-full mt-1 border rounded-xl p-3 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400">
            </div>

            <div class="flex gap-3">

                <button class="w-1/2 bg-gradient-to-r from-yellow-400 to-orange-500 text-white py-3 rounded-xl font-semibold shadow hover:opacity-90 transition">
                    🔍 Filter
                </button>

                <a href="{{ route('admin.laporan.cetak', request()->all()) }}"
                   target="_blank"
                   class="w-1/2 text-center bg-gradient-to-r from-red-500 to-pink-500 text-white py-3 rounded-xl font-semibold shadow hover:opacity-90 transition">
                    🖨 Cetak
                </a>

            </div>

        </form>

    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

        <table class="min-w-full text-sm">

            <thead class="bg-gradient-to-r from-red-500 to-yellow-400 text-white">
                <tr>
                    <th class="p-4 text-left">No</th>
                    <th class="p-4 text-left">Nama</th>
                    <th class="p-4 text-left">Umur</th>
                    <th class="p-4 text-left">Berat</th>
                    <th class="p-4 text-left">Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($balita as $i => $b)
                <tr class="border-b hover:bg-yellow-50 transition">
                    <td class="p-4">{{ $i + 1 }}</td>
                    <td class="p-4 font-semibold text-gray-700">{{ $b->nama }}</td>
                    <td class="p-4">{{ $b->umur }} tahun</td>
                    <td class="p-4">{{ $b->berat }} kg</td>
                    <td class="p-4">{{ $b->created_at->format('d-m-Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-6 text-center text-gray-500">
                        🚫 Tidak ada data
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>

    </div>

</div>
@endsection