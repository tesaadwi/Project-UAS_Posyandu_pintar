@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100 flex items-center justify-center p-6">

    <!-- CARD -->
    <div class="w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden">

        <!-- HEADER -->
        <div class="bg-gradient-to-r from-yellow-400 via-orange-400 to-red-500 p-6 text-white">
            <h1 class="text-3xl font-extrabold flex items-center gap-2">
                Tambah Kader
            </h1>
            <p class="text-sm opacity-90 mt-1">
                Isi data kader dengan lengkap dan benar
            </p>
        </div>

        <!-- FORM -->
        <div class="p-8 space-y-5">

            <form action="{{ route('admin.kader.store') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Nama -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">
                        👤 Nama Lengkap
                    </label>
                    <input type="text" name="name"
                        placeholder="Masukkan nama lengkap"
                        class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-orange-400 focus:border-orange-400 focus:outline-none transition shadow-sm">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">
                        📧 Email
                    </label>
                    <input type="email" name="email"
                        placeholder="contoh@email.com"
                        class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-orange-400 focus:border-orange-400 focus:outline-none transition shadow-sm">
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">
                        🔒 Password
                    </label>
                    <input type="password" name="password"
                        placeholder="Minimal 6 karakter"
                        class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-orange-400 focus:border-orange-400 focus:outline-none transition shadow-sm">
                </div>

                <!-- BUTTON -->
                <div class="pt-4 flex gap-3">

                    <a href="{{ route('admin.kader.index') }}"
                       class="w-1/2 text-center bg-gray-200 hover:bg-gray-300 text-gray-700 py-3 rounded-xl font-semibold transition">
                        ← Kembali
                    </a>

                    <button type="submit"
                        class="w-1/2 bg-gradient-to-r from-yellow-400 to-red-500 hover:opacity-90 text-white font-semibold py-3 rounded-xl shadow-md transition">
                         Simpan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection