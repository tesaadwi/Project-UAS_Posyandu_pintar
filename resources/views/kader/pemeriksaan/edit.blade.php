@extends('layouts.app')

@section('content')

<div class="p-6">

    <h1 class="text-2xl font-bold text-green-700 mb-6">
        Edit Pemeriksaan
    </h1>

    <div class="bg-white p-6 rounded-2xl shadow-md">

        <form action="{{ route('kader.pemeriksaan.update', $pemeriksaan->id) }}"
              method="POST"
              class="space-y-4">

            @csrf
            @method('PUT')

            <!-- BALITA -->
            <select name="balita_id" class="w-full border p-2 rounded-lg">
                @foreach($balitas as $b)
                    <option value="{{ $b->id }}"
                        {{ $pemeriksaan->balita_id == $b->id ? 'selected' : '' }}>
                        {{ $b->nama }}
                    </option>
                @endforeach
            </select>

            <!-- BB -->
            <input type="number" name="berat_badan"
                   value="{{ $pemeriksaan->berat_badan }}"
                   class="w-full border p-2 rounded-lg">

            <!-- TB -->
            <input type="number" name="tinggi_badan"
                   value="{{ $pemeriksaan->tinggi_badan }}"
                   class="w-full border p-2 rounded-lg">

            <!-- LK -->
            <input type="number" name="lingkar_kepala"
                   value="{{ $pemeriksaan->lingkar_kepala }}"
                   class="w-full border p-2 rounded-lg">

            <!-- TANGGAL -->
            <input type="date" name="tanggal_periksa"
                   value="{{ $pemeriksaan->tanggal_periksa }}"
                   class="w-full border p-2 rounded-lg">

            <!-- CATATAN -->
            <textarea name="catatan"
                      class="w-full border p-2 rounded-lg">{{ $pemeriksaan->catatan }}</textarea>

            <button class="bg-yellow-500 text-white px-4 py-2 rounded-lg">
                Update
            </button>

        </form>

    </div>

</div>

@endsection