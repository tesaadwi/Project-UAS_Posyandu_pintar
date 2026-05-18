@extends('layouts.app')

@section('content')

<div class="p-6">

    <h1 class="text-2xl font-bold text-green-700 mb-6">
        Detail Pemeriksaan
    </h1>

    <div class="bg-white p-6 rounded-2xl shadow-md space-y-3">

        <p><b>Nama Balita:</b> {{ $pemeriksaan->balita->nama ?? '-' }}</p>
        <p><b>Berat Badan:</b> {{ $pemeriksaan->berat_badan }} kg</p>
        <p><b>Tinggi Badan:</b> {{ $pemeriksaan->tinggi_badan }} cm</p>
        <p><b>Lingkar Kepala:</b> {{ $pemeriksaan->lingkar_kepala }} cm</p>
        <p><b>Tanggal:</b> {{ $pemeriksaan->tanggal_periksa }}</p>

        <p>
            <b>Status Gizi:</b>
            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg">
                {{ $pemeriksaan->status_gizi }}
            </span>
        </p>

        <p><b>Catatan:</b> {{ $pemeriksaan->catatan ?? '-' }}</p>

        <a href="{{ route('kader.pemeriksaan.index') }}"
           class="inline-block mt-4 bg-gray-500 text-white px-4 py-2 rounded-lg">
            Kembali
        </a>

    </div>

</div>

@endsection