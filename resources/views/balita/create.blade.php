@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-pink-100 via-purple-100 to-blue-100 p-6">

    <div class="max-w-2xl mx-auto">

        <!-- Card -->
        <div class="bg-white/80 backdrop-blur-md shadow-xl rounded-3xl p-8 border border-white">

            <h1 class="text-3xl font-bold text-center mb-8 bg-gradient-to-r from-pink-500 via-purple-500 to-blue-500 text-transparent bg-clip-text">
                Tambah Balita
            </h1>

            <form action="{{ route('balita.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="text-sm font-semibold text-purple-700">Nama</label>
                    <input type="text" name="nama"
                        class="w-full mt-1 border border-pink-200 focus:border-purple-400 focus:ring-2 focus:ring-purple-200 p-3 rounded-xl outline-none">
                </div>

                <div>
                    <label class="text-sm font-semibold text-blue-600">Nama Orang Tua</label>
                    <input type="text" name="nama_ortu"
                        class="w-full mt-1 border border-blue-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-200 p-3 rounded-xl outline-none">
                </div>

                <div>
                    <label class="text-sm font-semibold text-pink-600">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir"
                        class="w-full mt-1 border border-pink-200 focus:border-pink-400 focus:ring-2 focus:ring-pink-200 p-3 rounded-xl outline-none">
                </div>

                <div>
                    <label class="text-sm font-semibold text-purple-600">Jenis Kelamin</label>
                    <select name="jenis_kelamin"
                        class="w-full mt-1 border border-purple-200 focus:border-purple-400 focus:ring-2 focus:ring-purple-200 p-3 rounded-xl outline-none">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-semibold text-blue-600">Alamat</label>
                    <textarea name="alamat" rows="3"
                        class="w-full mt-1 border border-blue-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-200 p-3 rounded-xl outline-none"></textarea>
                </div>

                <button class="w-full py-3 rounded-xl text-white font-semibold
                    bg-gradient-to-r from-pink-500 via-purple-500 to-blue-500
                    hover:opacity-90 transition">
                    Simpan Data
                </button>

            </form>

        </div>
    </div>

</div>

@endsection