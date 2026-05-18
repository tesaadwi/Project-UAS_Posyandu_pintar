@extends('layouts.app')

@section('content')

<div class="p-6 max-w-3xl mx-auto">

    <!-- CARD UTAMA -->
    <div class="bg-gradient-to-br from-pink-50 via-purple-50 to-blue-50 
                p-6 rounded-2xl shadow-lg border border-purple-100 space-y-6">

        <!-- TITLE -->
        <h1 class="text-3xl font-bold text-transparent bg-clip-text 
                   bg-gradient-to-r from-pink-500 via-purple-500 to-blue-500">
            Detail Balita
        </h1>

        <!-- DATA BALITA -->
        <div class="border-t border-purple-200 pt-4 space-y-3 text-gray-700">

            <p class="flex justify-between">
                <span class="font-semibold text-purple-600">Nama</span>
                <span>{{ $balita->nama }}</span>
            </p>

            <p class="flex justify-between">
                <span class="font-semibold text-pink-600">Nama Orang Tua</span>
                <span>{{ $balita->nama_ortu }}</span>
            </p>

            <p class="flex justify-between">
                <span class="font-semibold text-blue-600">Tanggal Lahir</span>
                <span>{{ $balita->tanggal_lahir }}</span>
            </p>

            <p class="flex justify-between">
                <span class="font-semibold text-purple-600">Jenis Kelamin</span>
                <span>{{ $balita->jenis_kelamin }}</span>
            </p>

            <p class="flex justify-between">
                <span class="font-semibold text-pink-600">Alamat</span>
                <span>{{ $balita->alamat }}</span>
            </p>

        </div>

        <!-- STATUS GIZI + KETERANGAN -->
            <div class="pt-4">

                @php
                    $latest = \App\Models\Pemeriksaan::where('balita_id', $balita->id)
                                ->latest()
                                ->first();

                    $status = $latest->status_gizi ?? null;
                @endphp

                <div class="p-5 rounded-xl shadow text-white
                    @if($status == 'normal') bg-green-500
                    @elseif($status == 'kurang_gizi') bg-yellow-500
                    @elseif($status == 'gizi_buruk') bg-red-500
                    @elseif($status == 'stunting') bg-purple-600
                    @else bg-gray-400
                    @endif
                ">

                    <h2 class="text-xl font-bold">
                        Status Gizi:
                        {{ $status ? strtoupper(str_replace('_', ' ', $status)) : 'TIDAK TERSEDIA' }}
                    </h2>

                    <p class="mt-2 text-sm opacity-95">

                        @if($status == 'normal')
                            Anak memiliki berat dan tinggi badan sesuai usia. Kondisi gizi baik.
                        @elseif($status == 'kurang_gizi')
                            Asupan gizi anak kurang dari kebutuhan normal, perlu perbaikan pola makan.
                        @elseif($status == 'gizi_buruk')
                            Kondisi gizi sangat kurang dan berisiko mengganggu kesehatan anak.
                        @elseif($status == 'stunting')
                            Pertumbuhan anak terhambat akibat kekurangan gizi jangka panjang.
                        @else
                            Belum ada data pemeriksaan untuk anak ini.
                        @endif

                    </p>

                </div>

            </div>
        </div>

        <!-- BUTTON -->
        <div class="pt-4">
            <a href="{{ route('balita.index') }}"
               class="inline-block bg-gradient-to-r from-pink-500 via-purple-500 to-blue-500 
                      text-white px-5 py-2 rounded-xl shadow hover:scale-105 transition">
                ← Kembali
            </a>
        </div>

    </div>

</div>

@endsection