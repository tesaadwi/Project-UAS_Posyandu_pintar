@extends('layouts.app')

@section('content')

<div class="p-6">

    <div class="bg-white p-6 rounded-2xl shadow">

        <h1 class="text-2xl font-bold text-purple-700 mb-4">
            Detail Imunisasi
        </h1>

        <div class="space-y-2">
            <p><strong>Balita:</strong> {{ $imunisasi->balita->nama }}</p>
            <p><strong>Jenis:</strong> {{ $imunisasi->jenis_imunisasi }}</p>
            <p><strong>Tanggal:</strong> {{ $imunisasi->tanggal_imunisasi }}</p>
            <p><strong>Keterangan:</strong> {{ $imunisasi->keterangan ?? '-' }}</p>
        </div>

        <a href="{{ route('kader.imunisasi.index') }}"
           class="inline-block mt-4 bg-gray-600 text-white px-4 py-2 rounded-xl">
            Kembali
        </a>

    </div>

</div>

@endsection