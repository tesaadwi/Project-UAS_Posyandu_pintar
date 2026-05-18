<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posyandu Pintar</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/aos@next/dist/aos.css"/>
</head>

<body class="bg-gradient-to-br from-green-50 via-blue-50 to-white">

<!-- NAVBAR -->
<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-center">

        <h1 class="text-3xl font-bold text-green-700">
            Posyandu Pintar 👶
        </h1>

    </div>
</nav>


<!-- HERO -->
<section class="min-h-screen flex items-center justify-center px-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12
        items-center max-w-6xl">

        <!-- TEXT -->
        <div data-aos="fade-right">

            <h1 class="text-5xl md:text-6xl
                font-extrabold text-green-700
                mb-5 leading-tight">

                Posyandu Pintar 👶

            </h1>

            <p class="text-gray-600 mb-6 text-lg">
                Sistem monitoring kesehatan ibu dan anak
                berbasis digital untuk mendukung
                masyarakat Indonesia yang sehat dan cerdas.
            </p>

            <!-- BUTTON LOGIN REGISTER (HANYA DI SINI) -->
            <div class="flex gap-4 mb-8">

                <a href="{{ route('login') }}"
                   class="bg-green-600 text-white px-6 py-3
                   rounded-xl shadow-md hover:bg-green-700 transition">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="bg-blue-600 text-white px-6 py-3
                   rounded-xl shadow-md hover:bg-blue-700 transition">
                    Register
                </a>

            </div>


            <!-- FEATURE -->
            <div class="space-y-3">

                <div class="bg-white p-4 rounded-xl shadow
                    hover:shadow-lg hover:scale-105 transition">
                    ❤️ Monitoring Kesehatan Balita
                </div>

                <div class="bg-white p-4 rounded-xl shadow
                    hover:shadow-lg hover:scale-105 transition">
                    📊 Grafik Pertumbuhan Otomatis
                </div>

                <div class="bg-white p-4 rounded-xl shadow
                    hover:shadow-lg hover:scale-105 transition">
                    🔔 Reminder Jadwal Posyandu
                </div>

            </div>

        </div>


        <!-- IMAGE -->
        <div data-aos="fade-left"
             class="flex justify-center">

            <div class="bg-white p-6 rounded-3xl shadow-xl">

                <img src="{{ asset('images/hero_posyandu.jpg') }}"
                     class="w-80 md:w-96"
                     alt="Posyandu">

            </div>

        </div>

    </div>

</section>


<!-- ABOUT -->
<section class="py-20 bg-white">

    <div class="max-w-5xl mx-auto px-6 text-center">

        <h2 class="text-4xl font-bold text-green-700 mb-6">
            Tentang Posyandu Pintar
        </h2>

        <p class="text-gray-600 text-lg">
            Posyandu Pintar membantu kader dan orang tua
            dalam memantau kesehatan balita secara
            cepat, aman, dan modern.
        </p>

    </div>

</section>


<!-- STATISTIK -->
<section class="py-20">

    <h2 class="text-center text-4xl font-bold
        text-green-700 mb-12">

        Statistik Posyandu

    </h2>

    <div class="grid grid-cols-1 md:grid-cols-3
        gap-6 max-w-5xl mx-auto px-6">

        <div data-aos="zoom-in"
             class="bg-green-50 p-8 rounded-2xl
             text-center shadow hover:shadow-lg transition">

            <h1 class="text-5xl font-bold text-green-700">
                120+
            </h1>

            <p class="text-gray-600 mt-2">
                Balita Aktif
            </p>

        </div>


        <div data-aos="zoom-in"
             class="bg-blue-50 p-8 rounded-2xl
             text-center shadow hover:shadow-lg transition">

            <h1 class="text-5xl font-bold text-blue-700">
                85%
            </h1>

            <p class="text-gray-600 mt-2">
                Imunisasi Lengkap
            </p>

        </div>


        <div data-aos="zoom-in"
             class="bg-pink-50 p-8 rounded-2xl
             text-center shadow hover:shadow-lg transition">

            <h1 class="text-5xl font-bold text-pink-700">
                50+
            </h1>

            <p class="text-gray-600 mt-2">
                Kader Aktif
            </p>

        </div>

    </div>

</section>


<!-- FOOTER -->
<footer class="bg-green-700 text-white py-6">

    <div class="text-center">
        © 2026 Posyandu Pintar |
        Sistem Informasi Posyandu Digital
    </div>

</footer>


<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000
    });
</script>

</body>
</html>