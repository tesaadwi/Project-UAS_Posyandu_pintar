@extends('layouts.app')

@section('content')

<div class="p-6">

    <div class="bg-white rounded-2xl shadow p-6 space-y-4">

        <h1 class="text-2xl font-bold text-green-700">
            Detail Jadwal
        </h1>

        <div>
            <p class="text-gray-500">Tanggal</p>
            <p class="text-lg font-semibold">
                {{ $jadwal->tanggal }}
            </p>
        </div>

        <div>
            <p class="text-gray-500">Lokasi</p>
            <p class="text-lg font-semibold">
                {{ $jadwal->lokasi }}
            </p>
        </div>

        <div>
            <p class="text-gray-500">Kegiatan</p>
            <p class="text-lg font-semibold">
                {{ $jadwal->kegiatan }}
            </p>
        </div>

        <a href="{{ route('kader.jadwal.index') }}"
           class="inline-block mt-4 bg-gray-600 text-white px-4 py-2 rounded-xl">
            Kembali
        </a>

    </div>

</div>

@endsection