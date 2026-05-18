@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-pink-50 via-blue-50 to-purple-100 p-6">

    <div class="max-w-2xl mx-auto">

        <h1 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-pink-500 via-purple-600 to-blue-600 mb-6">
            Edit Data Balita
        </h1>

        <form action="{{ route('balita.update', $balita->id) }}" method="POST"
              class="space-y-5 bg-white/80 backdrop-blur p-6 rounded-2xl shadow-lg border border-purple-100">

            @csrf
            @method('PUT')

            <!-- NAMA -->
            <div>
                <label class="block text-sm font-semibold text-purple-700 mb-1">Nama</label>
                <input type="text"
                       name="nama"
                       value="{{ $balita->nama }}"
                       class="w-full border border-pink-200 focus:border-purple-400 focus:ring-2 focus:ring-pink-200 p-2 rounded-xl outline-none"
                       required>
            </div>

            <!-- NAMA ORTU -->
            <div>
                <label class="block text-sm font-semibold text-blue-600 mb-1">Nama Orang Tua</label>
                <input type="text"
                       name="nama_ortu"
                       value="{{ $balita->nama_ortu }}"
                       class="w-full border border-blue-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-200 p-2 rounded-xl outline-none"
                       required>
            </div>

            <!-- TANGGAL LAHIR -->
            <div>
                <label class="block text-sm font-semibold text-purple-600 mb-1">Tanggal Lahir</label>
                <input type="date"
                       name="tanggal_lahir"
                       value="{{ $balita->tanggal_lahir }}"
                       class="w-full border border-purple-200 focus:border-purple-400 focus:ring-2 focus:ring-purple-200 p-2 rounded-xl outline-none"
                       required>
            </div>

            <!-- JENIS KELAMIN -->
            <div>
                <label class="block text-sm font-semibold text-pink-600 mb-1">Jenis Kelamin</label>

                <select name="jenis_kelamin"
                        class="w-full border border-pink-200 focus:border-pink-400 focus:ring-2 focus:ring-pink-200 p-2 rounded-xl outline-none"
                        required>

                    <option value="Laki-laki" {{ $balita->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                        Laki-laki
                    </option>

                    <option value="Perempuan" {{ $balita->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                        Perempuan
                    </option>

                </select>
            </div>

            <!-- ALAMAT -->
            <div>
                <label class="block text-sm font-semibold text-blue-700 mb-1">Alamat</label>
                <textarea name="alamat"
                          class="w-full border border-blue-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-200 p-2 rounded-xl outline-none"
                          rows="3">{{ $balita->alamat }}</textarea>
            </div>

            <!-- BUTTON -->
            <button class="w-full bg-gradient-to-r from-pink-500 via-purple-500 to-blue-500 text-white font-semibold py-2 rounded-xl shadow-md hover:opacity-90 transition">
                Update Data
            </button>

        </form>

    </div>

</div>

@endsection