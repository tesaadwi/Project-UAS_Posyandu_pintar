@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100 flex items-center justify-center p-6">

    <div class="w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden">

        <!-- HEADER -->
        <div class="bg-gradient-to-r from-pink-500 via-purple-500 to-blue-500 p-6 text-white">
            <h1 class="text-3xl font-extrabold">
                💉 Tambah Imunisasi
            </h1>
            <p class="text-sm opacity-90 mt-1">
                Input data imunisasi balita posyandu
            </p>
        </div>

        <!-- FORM -->
        <form action="{{ route('kader.imunisasi.store') }}" method="POST"
              class="p-8 space-y-5">

            @csrf

            <!-- BALITA -->
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">
                    👶 Balita
                </label>

                <select name="balita_id"
                        class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-pink-400 focus:border-pink-400">
                    @foreach($balitas as $b)
                        <option value="{{ $b->id }}">{{ $b->nama }}</option>
                    @endforeach
                </select>
            </div>

            <!-- JENIS IMUNISASI -->
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">
                    💉 Jenis Imunisasi
                </label>

                <select name="jenis_imunisasi"
                        class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-purple-400 focus:border-purple-400">

                    @foreach($jenisImunisasi as $jenis)
                        <option value="{{ $jenis }}">{{ $jenis }}</option>
                    @endforeach

                </select>
            </div>

            <!-- TANGGAL -->
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">
                    📅 Tanggal Imunisasi
                </label>

                <input type="date" name="tanggal_imunisasi"
                       class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-400 focus:border-blue-400">
            </div>

            <!-- KETERANGAN -->
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">
                    📝 Keterangan
                </label>

                <textarea name="keterangan" rows="3"
                          class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-purple-400 focus:border-purple-400"></textarea>
            </div>

            <!-- BUTTON -->
            <button type="submit"
                    class="w-full bg-gradient-to-r from-pink-500 via-purple-500 to-blue-500 hover:opacity-90 text-white py-3 rounded-xl font-semibold shadow-lg transition">
                Simpan Data
            </button>

        </form>

    </div>

</div>

@endsection