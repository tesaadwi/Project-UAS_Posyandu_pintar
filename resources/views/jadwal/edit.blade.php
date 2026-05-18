@extends('layouts.app')

@section('content')

<div class="p-6">

    <div class="bg-white rounded-2xl shadow p-6">

        <h1 class="text-2xl font-bold text-yellow-600 mb-6">
            Edit Jadwal
        </h1>

        <form action="{{ route('kader.jadwal.update', $jadwal->id) }}" method="POST" class="space-y-4">

            @csrf
            @method('PUT')

            <!-- TANGGAL -->
            <div>
                <label class="block font-medium mb-1">Tanggal</label>
                <input type="date"
                       name="tanggal"
                       value="{{ $jadwal->tanggal }}"
                       class="w-full border p-2 rounded-lg">
            </div>

            <!-- LOKASI -->
            <div>
                <label class="block font-medium mb-1">Lokasi</label>
                <input type="text"
                       name="lokasi"
                       value="{{ $jadwal->lokasi }}"
                       class="w-full border p-2 rounded-lg">
            </div>

            <!-- KEGIATAN -->
            <div>
                <label class="block font-medium mb-1">Kegiatan</label>
                <input type="text"
                       name="kegiatan"
                       value="{{ $jadwal->kegiatan }}"
                       class="w-full border p-2 rounded-lg">
            </div>

            <button type="submit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">
                Update
            </button>

        </form>

    </div>

</div>

@endsection