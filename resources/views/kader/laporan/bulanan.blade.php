@extends('layouts.app')

@section('content')
<div class="p-6">

    <h1 class="text-2xl font-bold mb-4 text-red-600">
        📊 Laporan Bulanan Posyandu
    </h1>

    <!-- FILTER -->
    <form method="GET" class="flex gap-3 mb-6">

        <select name="bulan" class="border p-2 rounded focus:ring-2 focus:ring-red-400">
            @for($i=1; $i<=12; $i++)
                <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                    {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                </option>
            @endfor
        </select>

        <input type="number"
               name="tahun"
               value="{{ $tahun }}"
               class="border p-2 rounded w-24 focus:ring-2 focus:ring-yellow-400">

        <button class="bg-red-500 hover:bg-yellow-500 text-white px-4 py-2 rounded transition">
            Filter
        </button>

    </form>

    <!-- TABLE -->
    <div class="bg-white shadow rounded-xl overflow-hidden border border-red-100">

        <table class="w-full">
            <thead class="bg-yellow-100 text-red-700">
                <tr>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Lokasi</th>
                    <th class="p-3">Kegiatan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($jadwals as $j)
                    <tr class="border-t hover:bg-red-50">
                        <td class="p-3">{{ $j->tanggal }}</td>
                        <td class="p-3">{{ $j->lokasi }}</td>
                        <td class="p-3">{{ $j->kegiatan }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="p-4 text-center text-gray-500">
                            Tidak ada data pada bulan ini
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <!-- CHART -->
    <div class="bg-white mt-6 p-4 rounded-xl shadow border border-yellow-200">

        <h2 class="font-bold mb-4 text-red-600">📈 Grafik Jadwal Posyandu</h2>

        <canvas id="jadwalChart"></canvas>

    </div>

</div>
@endsection

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('jadwalChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($labels) !!},
            datasets: [{
                label: 'Jumlah Jadwal',
                data: {!! json_encode($data) !!},
                backgroundColor: 'rgba(239,68,68,0.6)',
                borderColor: 'rgba(234,179,8,1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>