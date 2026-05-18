@extends('layouts.app')

@section('content')
<div class="p-6 bg-gradient-to-br from-orange-50 via-white to-yellow-50 min-h-screen">

    <!-- TITLE -->
    <h1 class="text-3xl font-bold text-orange-600 mb-6">
        Tambah Jadwal Posyandu
    </h1>

    <!-- FORM CARD -->
    <form action="{{ route('kader.jadwal.store') }}" method="POST"
          class="bg-white p-6 rounded-2xl shadow-lg border border-orange-100 space-y-5">

        @csrf

        <!-- TANGGAL -->
        <div>
            <label class="block mb-2 font-semibold text-orange-600">
                📅 Tanggal
            </label>
            <input type="date" name="tanggal"
                   class="w-full border border-orange-200 p-3 rounded-xl
                          focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                   required>
        </div>

        <!-- LOKASI -->
        <div>
            <label class="block mb-2 font-semibold text-orange-600">
                📍 Lokasi
            </label>
            <input type="text" name="lokasi"
                   placeholder="Contoh: Balai Desa / Posyandu Melati"
                   class="w-full border border-orange-200 p-3 rounded-xl
                          focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                   required>
        </div>

        <!-- KEGIATAN -->
        <div>
            <label class="block mb-2 font-semibold text-orange-600">
                🧸 Kegiatan
            </label>
            <input type="text" name="kegiatan"
                   placeholder="Contoh: Penimbangan & Imunisasi"
                   class="w-full border border-orange-200 p-3 rounded-xl
                          focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                   required>
        </div>

        <!-- BUTTON -->
        <div class="flex gap-3 pt-2">

            <button type="submit"
                    class="bg-gradient-to-r from-orange-500 to-yellow-400
                           text-white px-5 py-2 rounded-xl shadow
                           hover:opacity-90 transition">
                Simpan
            </button>

            <a href="{{ route('kader.jadwal.index') }}"
               class="bg-gray-200 text-gray-700 px-5 py-2 rounded-xl
                      hover:bg-gray-300 transition">
                Batal
            </a>

        </div>

    </form>

</div>
@endsection