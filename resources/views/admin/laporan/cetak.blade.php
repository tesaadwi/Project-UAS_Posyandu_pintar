@extends('layouts.app')

@section('content')

<div class="p-6">

    <h2 class="text-2xl font-bold mb-4">📄 Cetak Laporan Balita</h2>

    <table class="w-full border border-gray-300">
        <thead>
            <tr class="bg-gray-100">
                <th class="border p-2">Nama</th>
                <th class="border p-2">Umur</th>
                <th class="border p-2">Berat</th>
                <th class="border p-2">Tanggal</th>
            </tr>
        </thead>

        <tbody>
            @forelse($balita as $b)
            <tr>
                <td class="border p-2">{{ $b->nama ?? '-' }}</td>
                <td class="border p-2">{{ $b->umur ?? '-' }}</td>
                <td class="border p-2">{{ $b->berat ?? '-' }}</td>
                <td class="border p-2">
                    {{ $b->created_at ? $b->created_at->format('d-m-Y') : '-' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center p-3 text-gray-500">
                    Tidak ada data
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection