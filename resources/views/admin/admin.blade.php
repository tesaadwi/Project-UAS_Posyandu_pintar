@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100 p-8 space-y-8">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-purple-600 to-indigo-600
        rounded-3xl shadow-lg p-8 text-white">

        <h1 class="text-4xl font-bold mb-2">
            Dashboard Admin 👨‍💻
        </h1>

        <p class="text-lg opacity-90">
            Monitoring data posyandu secara keseluruhan
        </p>

    </div>

    <!-- CARD STATISTIK -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-6">

        <div class="bg-white rounded-2xl shadow p-6">
            <p>Total Balita</p>
            <h2 class="text-3xl font-bold text-blue-600">
                {{ $totalBalita }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl shadow p-6">
            <p>Orang Tua</p>
            <h2 class="text-3xl font-bold text-green-600">
                {{ $totalOrangtua }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl shadow p-6">
            <p>Kader</p>
            <h2 class="text-3xl font-bold text-purple-600">
                {{ $totalKader }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl shadow p-6">
            <p>Kegiatan Bulan Ini</p>
            <h2 class="text-3xl font-bold text-yellow-500">
                {{ $kegiatanBulanIni }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl shadow p-6">
            <p>Resiko Stunting</p>
            <h2 class="text-3xl font-bold text-red-500">
                {{ $resikoAnak }}
            </h2>
        </div>

    </div>

    <!-- GRAFIK PIE (PUNYA KAMU) -->
    <div class="bg-white p-6 rounded-2xl shadow">

        <h2 class="text-xl font-bold mb-4">
            Grafik Status Gizi
        </h2>

        <canvas id="chartGizi"></canvas>

    </div>

    <!-- 🔥 TAMBAHAN: GRAFIK BATANG -->
    <div class="bg-white p-6 rounded-2xl shadow">

        <h2 class="text-xl font-bold mb-4">
            Grafik Data Posyandu (Bar Chart)
        </h2>

        <canvas id="chartBar"></canvas>

    </div>

</div>

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// PIE CHART (punya kamu)
const ctx = document.getElementById('chartGizi');

new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Normal', 'Kurang Gizi', 'Gizi Buruk'],
        datasets: [{
            data: @json($grafikStatus),
            backgroundColor: [
                '#22c55e',
                '#facc15',
                '#ef4444'
            ]
        }]
    }
});


// 🔥 BAR CHART (TAMBAHAN)
const ctxBar = document.getElementById('chartBar');

new Chart(ctxBar, {
    type: 'bar',
    data: {
        labels: ['Balita', 'Orang Tua', 'Kader', 'Kegiatan', 'Stunting'],
        datasets: [{
            label: 'Jumlah Data',
            data: [
                {{ $totalBalita }},
                {{ $totalOrangtua }},
                {{ $totalKader }},
                {{ $kegiatanBulanIni }},
                {{ $resikoAnak }}
            ],
            backgroundColor: [
                '#3b82f6',
                '#22c55e',
                '#a855f7',
                '#facc15',
                '#ef4444'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
</script>

@endsection