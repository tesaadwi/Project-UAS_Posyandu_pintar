@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 flex items-center justify-center p-6">

    <div class="w-full max-w-3xl bg-white rounded-3xl shadow-xl overflow-hidden">

        <!-- HEADER -->
        <div class="bg-gradient-to-r from-blue-500 to-cyan-500 p-6 text-white">
            <h2 class="text-2xl font-bold">Tambah Data Balita</h2>
            <p class="opacity-90 text-sm">Input data balita posyandu</p>
        </div>

        <!-- FORM -->
        <div class="p-8">

            <form action="{{ route('admin.balita.store') }}" method="POST" class="space-y-5">

                @csrf

                <!-- NAMA -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">
                        👶 Nama Balita
                    </label>
                    <input type="text" name="nama"
                           class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-400"
                           placeholder="Masukkan nama balita" required>
                </div>

                <!-- TANGGAL LAHIR -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">
                        🎂 Tanggal Lahir
                    </label>
                    <input type="date" name="tanggal_lahir"
                           class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-400"
                           required>
                </div>

                <!-- JENIS KELAMIN -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">
                        🚻 Jenis Kelamin
                    </label>
                    <select name="jenis_kelamin"
                            class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-400"
                            required>

                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>

                    </select>
                </div>

                <!-- NAMA ORANG TUA -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">
                        👨‍👩‍👧 Nama Orang Tua
                    </label>
                    <input type="text" name="nama_ortu"
                           class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-400"
                           placeholder="Masukkan nama orang tua"
                           required>
                </div>

                <!-- ALAMAT -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">
                        🏠 Alamat
                    </label>
                    <textarea name="alamat" rows="3"
                              class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-400"
                              placeholder="Masukkan alamat"
                              required></textarea>
                </div>

                <!-- BUTTON -->
                <div class="flex gap-3 pt-4">

                    <a href="{{ route('admin.balita.index') }}"
                       class="w-1/2 text-center bg-gray-200 hover:bg-gray-300 text-gray-700 py-3 rounded-xl">
                        ← Kembali
                    </a>

                    <button type="submit"
                            class="w-1/2 bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-xl">
                         Simpan Data
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
@endsection