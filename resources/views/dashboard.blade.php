<x-app-layout>

    <x-slot name="header">
        <h2 class="font-bold text-3xl text-gray-800">
            Dashboard Posyandu Pintar
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- HERO (SUDAH DIHAPUS HIJAU → DIGANTI CLEAN MODERN) -->
            <div data-aos="fade-down"
                class="bg-white border rounded-3xl shadow-md p-10 mb-8">

                <h1 class="text-4xl md:text-5xl font-bold mb-3 text-gray-800">
                    Selamat Datang 👋
                </h1>

                <p class="text-lg mb-5 text-gray-600">
                    Sistem Monitoring Kesehatan Ibu & Anak berbasis digital untuk Indonesia sehat
                </p>

                <a href="/balita"
                    class="bg-blue-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-blue-700">
                    Mulai Monitoring →
                </a>

            </div>


            <!-- WARNING STUNTING -->
            @if($stunting > 0)
            <div data-aos="fade-right"
                class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6">

                <h3 class="font-bold text-lg">
                    ⚠ Warning Stunting
                </h3>

                <p>
                    Ada {{ $stunting }} balita berisiko stunting
                </p>

            </div>
            @endif


            <!-- REMINDER -->
            @if($jadwalBesok->count() > 0)
            <div data-aos="fade-left"
                class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-lg mb-6">

                <h3 class="font-bold text-lg mb-2">
                    📅 Jadwal Posyandu Besok
                </h3>

                @foreach($jadwalBesok as $jadwal)
                    <p>
                        📍 {{ $jadwal->lokasi }} - {{ $jadwal->kegiatan }}
                    </p>
                @endforeach

            </div>
            @endif


            <!-- CARD STATISTIK -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

                <div class="bg-white shadow-md rounded-2xl p-6">
                    <h3 class="text-gray-500 font-semibold">👶 Total Balita</h3>
                    <p class="text-4xl font-bold text-blue-600 mt-3">{{ $totalBalita }}</p>
                </div>

                <div class="bg-white shadow-md rounded-2xl p-6">
                    <h3 class="text-gray-500 font-semibold">✅ Gizi Baik</h3>
                    <p class="text-4xl font-bold text-green-600 mt-3">{{ $giziBaik }}</p>
                </div>

                <div class="bg-white shadow-md rounded-2xl p-6">
                    <h3 class="text-gray-500 font-semibold">⚠️ Gizi Kurang</h3>
                    <p class="text-4xl font-bold text-red-600 mt-3">{{ $giziKurang }}</p>
                </div>

                <div class="bg-white shadow-md rounded-2xl p-6">
                    <h3 class="text-gray-500 font-semibold">📋 Total Pemeriksaan</h3>
                    <p class="text-4xl font-bold text-purple-600 mt-3">{{ $totalPemeriksaan }}</p>
                </div>

            </div>


            <!-- QUICK MENU -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

                <a href="/balita"
                    class="bg-white hover:bg-gray-50 hover:scale-105 transition rounded-2xl p-6 text-center shadow-md">

                    <div class="text-5xl mb-3">👶</div>
                    <h3 class="font-bold text-lg">Data Balita</h3>

                </a>

                <a href="/pemeriksaan"
                    class="bg-white hover:bg-gray-50 hover:scale-105 transition rounded-2xl p-6 text-center shadow-md">

                    <div class="text-5xl mb-3">🩺</div>
                    <h3 class="font-bold text-lg">Pemeriksaan</h3>

                </a>

                <a href="/jadwal"
                    class="bg-white hover:bg-gray-50 hover:scale-105 transition rounded-2xl p-6 text-center shadow-md">

                    <div class="text-5xl mb-3">📅</div>
                    <h3 class="font-bold text-lg">Jadwal</h3>

                </a>

                <a href="/artikel"
                    class="bg-white hover:bg-gray-50 hover:scale-105 transition rounded-2xl p-6 text-center shadow-md">

                    <div class="text-5xl mb-3">📚</div>
                    <h3 class="font-bold text-lg">Artikel Edukasi</h3>

                </a>

            </div>


            <!-- CHART -->
            <div data-aos="fade-up"
                class="bg-white shadow-md rounded-2xl p-6 mb-8">

                <h3 class="text-2xl font-bold mb-4">
                    Grafik Status Gizi Balita
                </h3>

                <canvas id="giziChart"></canvas>

            </div>


            <!-- DATA BALITA -->
            <div data-aos="fade-up"
                class="bg-white shadow-md rounded-2xl p-6 mb-8">

                <div class="flex justify-between mb-4">
                    <h3 class="text-2xl font-bold">Data Balita Terbaru</h3>

                    <a href="/balita" class="text-blue-500 font-semibold">
                        Lihat Semua
                    </a>
                </div>

                <table class="w-full">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-3">Nama</th>
                            <th class="text-left py-3">Orang Tua</th>
                            <th class="text-left py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($balitaTerbaru as $balita)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3">{{ $balita->nama }}</td>
                            <td class="py-3">{{ $balita->nama_ortu }}</td>
                            <td class="py-3">
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                    Aktif
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>


            <!-- ARTIKEL -->
            <div class="mb-8">

                <h3 class="text-2xl font-bold mb-4">Artikel Edukasi</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    @foreach($artikels as $artikel)

                    <div data-aos="fade-up"
                        class="bg-white shadow-md rounded-2xl overflow-hidden">

                        <img
                            src="{{ $artikel->gambar ? asset('storage/'.$artikel->gambar) : asset('images/default.jpg') }}"
                            class="w-full h-48 object-cover">

                        <div class="p-5">

                            <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-sm">
                                {{ $artikel->kategori }}
                            </span>

                            <h4 class="font-bold text-xl mt-3">
                                {{ $artikel->judul }}
                            </h4>

                            <p class="text-gray-500 mt-2">
                                {{ Str::limit($artikel->isi, 100) }}
                            </p>

                        </div>

                    </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>


    <!-- FOOTER -->
    <footer class="bg-white border-t py-6">
        <div class="text-center text-gray-500">
            © 2026 Posyandu Pintar | Sistem Informasi Posyandu Digital
        </div>
    </footer>


    <!-- AOS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>AOS.init();</script>


    <!-- CHART -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('giziChart');

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Gizi Baik', 'Gizi Kurang'],
                datasets: [{
                    data: [
                        {{ $giziBaik }},
                        {{ $giziKurang }}
                    ],
                    backgroundColor: ['#22c55e', '#ef4444']
                }]
            },
            options: {
                responsive: true
            }
        });
    </script>

</x-app-layout>