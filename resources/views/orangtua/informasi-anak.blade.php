@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-pink-400 to-blue-500 text-white p-6 rounded-2xl shadow-lg mb-6">
        <h2 class="text-3xl font-bold">👶 Informasi Anak</h2>
        <p class="text-sm opacity-90 mt-1">Detail data, pemeriksaan & imunisasi anak</p>
    </div>

    {{-- DATA ANAK --}}
    <div class="bg-white p-6 rounded-2xl shadow mb-6">

        @if($balita)
            <h3 class="text-xl font-bold text-gray-800 mb-3">
                {{ $balita->nama }}
            </h3>

            <div class="grid md:grid-cols-2 gap-4 text-gray-600">
                <p>📅 <span class="font-medium">Lahir:</span> {{ $balita->tanggal_lahir }}</p>
                <p>⚥ <span class="font-medium">Gender:</span> {{ $balita->jenis_kelamin }}</p>
                <p>👨‍👩‍👧 <span class="font-medium">Orang Tua:</span> {{ $balita->nama_ortu }}</p>
                <p>📍 <span class="font-medium">Alamat:</span> {{ $balita->alamat }}</p>
            </div>

            <span class="inline-block mt-4 px-3 py-1 text-sm bg-pink-100 text-pink-600 rounded-full">
                Data Aktif
            </span>
        @else
            <p class="text-red-500">Data anak tidak ditemukan.</p>
        @endif

    </div>

    {{-- RIWAYAT --}}
    <div class="mb-6">
        <h3 class="text-lg font-bold mb-3 text-gray-700">📈 Riwayat Pemeriksaan</h3>

        <div class="grid md:grid-cols-2 gap-4">
            @forelse($pemeriksaan as $p)
                <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition border-l-4 border-blue-400">
                    <p class="text-sm text-gray-400 mb-1">
                        📅 {{ $p->created_at->format('d-m-Y') }}
                    </p>
                    <p class="font-medium">⚖️ {{ $p->berat_badan }} kg</p>
                    <p class="font-medium">📏 {{ $p->tinggi_badan }} cm</p>
                    <p class="mt-2 text-sm">
                        <span class="px-2 py-1 bg-blue-100 text-blue-600 rounded">
                            {{ $p->status_gizi }}
                        </span>
                    </p>
                </div>
            @empty
                <p class="text-gray-500">Belum ada data pemeriksaan.</p>
            @endforelse
        </div>
    </div>

    {{-- IMUNISASI --}}
    <div>
        <h3 class="text-lg font-bold mb-3 text-gray-700">💉 Imunisasi</h3>

        <div class="grid md:grid-cols-2 gap-4">
            @forelse($imunisasi as $i)
                <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition border-l-4 border-pink-400">
                    <p class="text-sm text-gray-400 mb-1">
                        📅 {{ $i->created_at->format('d-m-Y') }}
                    </p>
                    <p class="font-medium text-gray-800">
                        💉 {{ $i->jenis_imunisasi }}
                    </p>
                    <p class="mt-2 text-sm">
                        <span class="px-2 py-1 bg-pink-100 text-pink-600 rounded">
                            {{ $i->status ?? '-' }}
                        </span>
                    </p>
                </div>
            @empty
                <p class="text-gray-500">Belum ada data imunisasi.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection