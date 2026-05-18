@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100 flex items-center justify-center p-6">

    <div class="w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden">

        <!-- HEADER -->
        <div class="bg-gradient-to-r from-pink-500 via-rose-400 to-fuchsia-500 p-6 text-white">
            <h1 class="text-3xl font-extrabold">
                Edit Kader
            </h1>
            <p class="text-sm opacity-90 mt-1">
                Perbarui data kader dengan benar
            </p>
        </div>

        <!-- FORM -->
        <div class="p-8">

            <form action="{{ route('admin.kader.update', $kader->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Nama -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">
                        👤 Nama Lengkap
                    </label>
                    <input type="text" name="name"
                        value="{{ $kader->name }}"
                        class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:border-pink-400 focus:outline-none">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">
                        📧 Email
                    </label>
                    <input type="email" name="email"
                        value="{{ $kader->email }}"
                        class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:border-pink-400 focus:outline-none">
                </div>

                <!-- BUTTON -->
                <div class="pt-4">
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-pink-500 to-rose-500 hover:opacity-90 text-white font-semibold py-3 rounded-xl shadow transition">
                        Update Kader
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

@endsection