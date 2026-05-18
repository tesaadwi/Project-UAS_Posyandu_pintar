@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100 p-8">

    <div class="max-w-6xl mx-auto">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Data Kader
                </h1>
                <p class="text-gray-500">
                    Kelola data kader posyandu
                </p>
            </div>

            <a href="{{ route('admin.kader.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-xl shadow transition">
               + Tambah Kader
            </a>
        </div>

        <!-- ALERT -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-xl mb-4 shadow">
                {{ session('success') }}
            </div>
        @endif

        <!-- TABLE -->
        <div class="bg-white rounded-2xl shadow overflow-hidden">

            <table class="w-full">

                <!-- HEADER TABLE (HIJAU) -->
                <thead class="bg-green-600 text-white">
                    <tr>
                        <th class="p-4 text-left">No</th>
                        <th class="p-4 text-left">Nama</th>
                        <th class="p-4 text-left">Email</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($kader as $i => $item)
                    <tr class="border-b hover:bg-green-50 transition">

                        <td class="p-4">{{ $i + 1 }}</td>

                        <td class="p-4 font-medium text-gray-800">
                            {{ $item->name }}
                        </td>

                        <td class="p-4 text-gray-600">
                            {{ $item->email }}
                        </td>

                        <td class="p-4 flex justify-center gap-2">

                            <!-- EDIT -->
                            <a href="{{ route('admin.kader.edit', $item->id) }}"
                               class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-lg transition">
                               Edit
                            </a>

                            <!-- DELETE -->
                            <form action="{{ route('admin.kader.destroy', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus kader ini?')">

                                @csrf
                                @method('DELETE')

                                <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg transition">
                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>
                    @empty

                    <tr>
                        <td colspan="4" class="p-6 text-center text-gray-500">
                            Belum ada data kader
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection