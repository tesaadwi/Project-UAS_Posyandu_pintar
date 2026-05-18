@extends('layouts.app')

@section('content')

<div class="p-6">

    <div class="bg-white p-6 rounded-2xl shadow-md">

        <h1 class="text-2xl font-bold text-purple-700 mb-6">
            Edit Data Imunisasi
        </h1>

        <form action="{{ route('kader.imunisasi.update', $imunisasi->id) }}" method="POST" class="space-y-4">

            @csrf
            @method('PUT')

            <!-- BALITA -->
            <div>
                <label class="block font-medium mb-1">Pilih Balita</label>

                <select name="balita_id"
                    class="w-full border rounded-lg p-2">

                    @foreach($balitas as $b)
                        <option value="{{ $b->id }}"
                            {{ $imunisasi->balita_id == $b->id ? 'selected' : '' }}>
                            {{ $b->nama }}
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- JENIS IMUNISASI -->
            <div>
                <label class="block font-medium mb-1">Jenis Imunisasi</label>

                <select name="jenis_imunisasi"
                    class="w-full border rounded-lg p-2">

                    @foreach($jenisImunisasi as $jenis)
                        <option value="{{ $jenis }}"
                            {{ $imunisasi->jenis_imunisasi == $jenis ? 'selected' : '' }}>
                            {{ $jenis }}
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- TANGGAL -->
            <div>
                <label class="block font-medium mb-1">Tanggal Imunisasi</label>

                <input type="date"
                       name="tanggal_imunisasi"
                       value="{{ $imunisasi->tanggal_imunisasi }}"
                       class="w-full border rounded-lg p-2">
            </div>

            <!-- KETERANGAN -->
            <div>
                <label class="block font-medium mb-1">Keterangan</label>

                <textarea name="keterangan"
                          class="w-full border rounded-lg p-2">{{ $imunisasi->keterangan }}</textarea>
            </div>

            <!-- BUTTON -->
            <div class="flex gap-3">

                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded-xl">
                    Update
                </button>

                <a href="{{ route('kader.imunisasi.index') }}"
                   class="bg-gray-500 text-white px-4 py-2 rounded-xl">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

@endsection