@extends('layouts.app')

@section('content')

<div>

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">
            👶 Data Balita
        </h2>

        <a href="{{ route('admin.balita.create') }}"
           class="px-5 py-2 rounded-xl text-white font-semibold shadow bg-gradient-to-r from-green-500 to-emerald-600 hover:opacity-90 transition">
            Tambah Data
        </a>
    </div>

    <!-- ALERT -->
    @if(session('success'))
        <div class="mb-4 p-4 rounded-xl bg-green-100 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <!-- CARD -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

        <table class="w-full text-sm">

            <!-- HEADER TABLE -->
            <thead class="bg-gradient-to-r from-green-500 to-emerald-600 text-white">
                <tr>
                    <th class="p-4 text-left">No</th>
                    <th class="p-4 text-left">Nama</th>
                    <th class="p-4 text-left">Tanggal Lahir</th>
                    <th class="p-4 text-left">Jenis Kelamin</th>
                    <th class="p-4 text-left">Orang Tua</th>
                    <th class="p-4 text-left">Alamat</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>

            <!-- BODY -->
            <tbody>
                @foreach($balita as $item)
                <tr class="border-t hover:bg-green-50 transition">
                    <td class="p-4">{{ $loop->iteration }}</td>
                    <td class="p-4 font-semibold">{{ $item->nama }}</td>
                    <td class="p-4">{{ $item->tanggal_lahir }}</td>
                    <td class="p-4">{{ $item->jenis_kelamin }}</td>
                    <td class="p-4">{{ $item->nama_ortu }}</td>
                    <td class="p-4">{{ $item->alamat }}</td>
                    <td class="p-4 flex gap-2 justify-center">

                        <!-- EDIT -->
                        <a href="{{ route('admin.balita.edit', $item->id) }}"
                           class="px-3 py-1 rounded-lg text-white bg-yellow-400 hover:bg-yellow-500 transition">
                            Edit
                        </a>

                        <!-- DELETE -->
                        <form action="{{ route('admin.balita.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button
                                class="px-3 py-1 rounded-lg text-white bg-red-500 hover:bg-red-600 transition">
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