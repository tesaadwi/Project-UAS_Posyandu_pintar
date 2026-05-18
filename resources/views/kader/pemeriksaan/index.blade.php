@extends('layouts.app')

@section('content')

<div class="p-6 space-y-6">

    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-green-700">
            Data Pemeriksaan
        </h1>

        <a href="{{ route('kader.pemeriksaan.create') }}"
           class="bg-green-600 text-white px-4 py-2 rounded-xl hover:bg-green-700">
            + Tambah Pemeriksaan
        </a>
    </div>

    <!-- ALERT -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow-md overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-green-600 text-white">
                    <tr>
                        <th class="p-3">Balita</th>
                        <th class="p-3">BB (kg)</th>
                        <th class="p-3">TB (cm)</th>
                        <th class="p-3">Status Gizi</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pemeriksaans as $p)

                    <tr class="border-b hover:bg-gray-50">

                        <td class="p-3 font-semibold">
                            {{ $p->balita->nama ?? '-' }}
                        </td>

                        <td class="p-3">
                            {{ $p->berat_badan }}
                        </td>

                        <td class="p-3">
                            {{ $p->tinggi_badan }}
                        </td>

                        <td class="p-3">
                            <span class="px-3 py-1 rounded-xl bg-blue-100 text-blue-700 text-sm">
                                {{ $p->status_gizi }}
                            </span>
                        </td>

                        <!-- AKSI -->
                        <td class="p-3 flex gap-2">

                            <!-- DETAIL -->
                            <a href="{{ route('kader.pemeriksaan.show', $p->id) }}"
                               class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg">
                                Detail
                            </a>

                            <!-- EDIT -->
                            <a href="{{ route('kader.pemeriksaan.edit', $p->id) }}"
                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-lg">
                                Edit
                            </a>

                            <!-- DELETE -->
                            <form action="{{ route('kader.pemeriksaan.destroy', $p->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin hapus data?')">

                                @csrf
                                @method('DELETE')

                                <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg">
                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="text-center p-6 text-gray-500">
                            Data pemeriksaan belum tersedia
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection