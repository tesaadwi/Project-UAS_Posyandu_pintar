@extends('layouts.app')

@section('content')

<div class="p-6 space-y-6">

    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-purple-700">
            Data Imunisasi
        </h1>

        <a href="{{ route('kader.imunisasi.create') }}"
           class="bg-green-600 text-white px-4 py-2 rounded-xl">
            + Tambah
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-x-auto">

        <table class="w-full">
            <thead class="bg-purple-600 text-white">
                <tr>
                    <th class="p-3">Balita</th>
                    <th class="p-3">Jenis</th>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($imunisasis as $i)
                <tr class="border-b">

                    <td class="p-3">{{ $i->balita->nama }}</td>
                    <td class="p-3">{{ $i->jenis_imunisasi }}</td>
                    <td class="p-3">{{ $i->tanggal_imunisasi }}</td>

                    <td class="p-3 flex gap-2">

                        <a href="{{ route('kader.imunisasi.show', $i->id) }}"
                           class="bg-blue-500 text-white px-3 py-1 rounded">
                            Detail
                        </a>

                        <a href="{{ route('kader.imunisasi.edit', $i->id) }}"
                           class="bg-yellow-500 text-white px-3 py-1 rounded">
                            Edit
                        </a>

                        <form action="{{ route('kader.imunisasi.destroy', $i->id) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')

                            <button class="bg-red-600 text-white px-3 py-1 rounded">
                                Hapus
                            </button>
                        </form>

                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>

    </div>

</div>

@endsection