@extends('layouts.app')

@section('content')

<div class="min-h-screen flex items-center justify-center p-6 bg-gray-100">

    <div class="w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden">

        <!-- HEADER -->
        <div class="bg-gradient-to-r from-pink-500 via-purple-500 to-blue-500 p-6 text-white">
            <h1 class="text-3xl font-extrabold">🩺 Tambah Pemeriksaan</h1>
            <p class="text-sm opacity-90 mt-1">Input data pemeriksaan balita</p>
        </div>

        <!-- FORM -->
        <div class="p-8">

            <form action="{{ route('kader.pemeriksaan.store') }}" method="POST" class="space-y-5">

                @csrf

                <!-- PILIH BALITA -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">👶 Pilih Balita</label>
                    <select name="balita_id"
                        class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-purple-400 focus:border-purple-400">
                        <option value="">-- Pilih Balita --</option>
                        @foreach($balitas as $b)
                            <option value="{{ $b->id }}">{{ $b->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- BB -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">⚖️ Berat Badan (kg)</label>
                    <input type="number" name="berat_badan"
                        class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-pink-400 focus:border-pink-400">
                </div>

                <!-- TB -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">📏 Tinggi Badan (cm)</label>
                    <input type="number" name="tinggi_badan"
                        class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-400 focus:border-blue-400">
                </div>

                <!-- LK -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">🧠 Lingkar Kepala (cm)</label>
                    <input type="number" name="lingkar_kepala"
                        class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-purple-400 focus:border-purple-400">
                </div>

                <!-- TANGGAL -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">📅 Tanggal Periksa</label>
                    <input type="date" name="tanggal_periksa"
                        class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-pink-400 focus:border-pink-400">
                </div>

                <!-- CATATAN -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">📝 Catatan</label>
                    <textarea name="catatan" rows="3"
                        class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-purple-400 focus:border-purple-400"></textarea>
                </div>

                <!-- BUTTON -->
                <div class="pt-4">
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-pink-500 via-purple-500 to-blue-500 hover:opacity-90 text-white py-3 rounded-xl font-semibold shadow-lg transition">
                        Simpan Data
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

@endsection