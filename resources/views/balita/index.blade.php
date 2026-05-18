@extends('layouts.app')

@section('content')

<div class="p-6 space-y-6">

    <!-- HEADER CARD -->
    <div class="bg-white p-6 rounded-2xl shadow-md border-l-4 border-green-600">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <h2 class="text-3xl font-bold text-green-700">
                    Data Balita
                </h2>
                <p class="text-gray-500">
                    Kelola data balita Posyandu Pintar
                </p>
            </div>

            <div class="flex gap-3">

                <a href="{{ route('balita.create') }}"
                   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl transition">
                    + Tambah Balita
                </a>

                <a href="{{ route('balita.pdf') }}"
                   class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl transition">
                    Export PDF
                </a>

            </div>

        </div>
    </div>

    <!-- ALERT -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <!-- FILTER -->
    <div class="bg-white p-6 rounded-2xl shadow-md">

        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <input type="text"
                   name="search"
                   placeholder="Cari Nama Balita"
                   value="{{ request('search') }}"
                   class="border rounded-xl p-2 w-full">

            <select name="status_gizi" class="border rounded-xl p-2 w-full">
                <option value="">-- Status Gizi --</option>
                <option value="Gizi Baik">Gizi Baik</option>
                <option value="Gizi Kurang">Gizi Kurang</option>
                <option value="Stunting">Stunting</option>
            </select>

            <input type="date"
                   name="tanggal"
                   value="{{ request('tanggal') }}"
                   class="border rounded-xl p-2 w-full">

            <button class="bg-green-600 hover:bg-green-700 text-white rounded-xl px-4 py-2">
                Filter
            </button>

        </form>

    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow-md overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-green-600 text-white">
                    <tr>
                        <th class="p-3">No</th>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Tanggal Lahir</th>
                        <th class="p-3">Orang Tua</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($balitas as $balita)

                    <tr class="border-b hover:bg-gray-50">

                        <td class="p-3">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-3 font-semibold text-gray-700">
                            {{ $balita->nama }}
                        </td>

                        <td class="p-3">
                            {{ $balita->tanggal_lahir }}
                        </td>

                        <td class="p-3">
                            {{ $balita->nama_ortu }}
                        </td>

                        <td class="p-3 flex gap-2">

                            <!-- DETAIL -->
                            <a href="{{ route('balita.show', $balita->id) }}"
                               class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg">
                                Detail
                            </a>

                            <!-- EDIT -->
                            <a href="{{ route('balita.edit', $balita->id) }}"
                               class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-lg">
                                Edit
                            </a>

                            <!-- DELETE -->
                            <form action="{{ route('balita.destroy', $balita->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button onclick="return confirm('Yakin hapus data?')"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg">
                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="text-center p-6 text-gray-500">
                            Data balita belum tersedia
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <!-- PAGINATION -->
    <div>
        {{ $balitas->links() }}
    </div>

</div>

@endsection