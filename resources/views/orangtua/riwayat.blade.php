@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-pink-400 to-blue-500 text-white p-6 rounded-2xl shadow-lg mb-6">
        <h2 class="text-2xl font-bold">
            📈 Riwayat Tumbuh Kembang
        </h2>
        <p class="text-sm opacity-90 mt-1">
            Pantau perkembangan berat dan tinggi anak
        </p>
    </div>

    <!-- LIST RIWAYAT -->
    <div class="space-y-4">

        @forelse($riwayat as $r)
            <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition border-l-4 border-pink-400">

                <!-- TANGGAL -->
                <div class="flex justify-between items-center mb-3">
                    <p class="text-sm text-gray-500">
                        {{ $r->created_at ? $r->created_at->format('d M Y') : '-' }}
                    </p>

                    <span class="text-xs bg-blue-100 text-blue-600 px-3 py-1 rounded-full">
                        Data
                    </span>
                </div>

                <!-- DATA -->
                <div class="grid md:grid-cols-3 gap-4 text-sm">

                    <div class="bg-pink-50 p-3 rounded-lg">
                        <p class="text-gray-500">Berat Badan</p>
                        <p class="font-bold text-pink-500 text-lg">
                            {{ $r->berat_badan ?? '-' }} kg
                        </p>
                    </div>

                    <div class="bg-blue-50 p-3 rounded-lg">
                        <p class="text-gray-500">Tinggi Badan</p>
                        <p class="font-bold text-blue-500 text-lg">
                            {{ $r->tinggi_badan ?? '-' }} cm
                        </p>
                    </div>

                    <div class="bg-purple-50 p-3 rounded-lg">
                        <p class="text-gray-500">Status Gizi</p>
                        <p class="font-bold text-purple-500 text-lg">
                            {{ $r->status_gizi ?? '-' }}
                        </p>
                    </div>

                </div>

            </div>

        @empty
            <div class="bg-white p-6 rounded-2xl shadow text-center">
                <p class="text-gray-400">
                    Belum ada riwayat tumbuh kembang.
                </p>
            </div>
        @endforelse

    </div>

</div>
@endsection