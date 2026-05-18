@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 flex items-center justify-center p-6">

    <div class="w-full max-w-3xl bg-white rounded-3xl shadow-2xl overflow-hidden">

        <!-- HEADER -->
        <div class="bg-gradient-to-r from-pink-500 via-rose-400 to-fuchsia-500 p-6 text-white">
            <h2 class="text-3xl font-extrabold">💖 Edit Data Balita</h2>
            <p class="opacity-90 text-sm mt-1">Perbarui data balita posyandu</p>
        </div>

        <!-- FORM -->
        <div class="p-8">

            <form action="{{ route('admin.balita.update', $balita->id) }}" method="POST" class="space-y-5">

                @csrf
                @method('PUT')

                <!-- NAMA -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">👶 Nama Balita</label>
                    <input type="text" name="nama"
                           value="{{ $balita->nama }}"
                           class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-pink-400 focus:border-pink-400"
                           required>
                </div>

                <!-- TANGGAL LAHIR -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">🎂 Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir"
                           value="{{ $balita->tanggal_lahir }}"
                           class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-pink-400 focus:border-pink-400"
                           required>
                </div>

                <!-- JENIS KELAMIN -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">
                        🚻 Jenis Kelamin
                    </label>

                    <select name="jenis_kelamin"
                            class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-pink-400 focus:border-pink-400"
                            required>

                        <option value="Laki-laki"
                            {{ $balita->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                            Laki-laki
                        </option>

                        <option value="Perempuan"
                            {{ $balita->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                            Perempuan
                        </option>

                    </select>
                </div>

                <!-- NAMA ORANG TUA -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">👨‍👩‍👧 Nama Orang Tua</label>
                    <input type="text" name="nama_ortu"
                           value="{{ $balita->nama_ortu }}"
                           class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-pink-400 focus:border-pink-400"
                           required>
                </div>

                <!-- ALAMAT -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">🏠 Alamat</label>
                    <textarea name="alamat" rows="3"
                              class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-pink-400 focus:border-pink-400"
                              required>{{ $balita->alamat }}</textarea>
                </div>

                <!-- BUTTON -->
                <div class="flex gap-3 pt-4">

                    <a href="{{ route('admin.balita.index') }}"
                       class="w-1/2 text-center bg-gray-200 hover:bg-gray-300 text-gray-700 py-3 rounded-xl font-semibold transition">
                        ← Kembali
                    </a>

                    <button type="submit"
                            class="w-1/2 bg-gradient-to-r from-pink-500 to-rose-500 hover:opacity-90 text-white py-3 rounded-xl font-semibold shadow transition">
                          Simpan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
@endsection