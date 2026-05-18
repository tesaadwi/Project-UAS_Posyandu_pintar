<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posyandu Pintar</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-gradient-to-b from-green-500 via-pink-500 to-blue-600 text-white p-6 shadow-2xl">

    <!-- LOGO / TITLE -->
    <div class="mb-10">
        <h1 class="text-3xl font-extrabold tracking-wide leading-tight">
            🌿 Posyandu Pintar
        </h1>
        <p class="text-sm opacity-90 mt-2">
            Sistem Informasi Kesehatan Anak
        </p>
    </div>

    @php
        $role = auth()->user()->role ?? 'guest';
    @endphp

    <!-- MENU WRAPPER -->
    <div class="bg-white/15 backdrop-blur-md rounded-2xl p-4">

        @switch($role)
            @case('orangtua')
                @include('partials.sidebar-orangtua')
                @break

            @case('kader')
                @include('partials.sidebar-kader')
                @break

            @case('admin')
                @include('partials.sidebar-admin')
                @break
        @endswitch

    </div>

</aside>

    <!-- CONTENT -->
    <main class="flex-1 p-8">

        <!-- HEADER MINI -->
        <div class="mb-6">
            <h2 class="text-xl font-semibold text-gray-700">
                👋 Halo, {{ auth()->user()->name ?? 'User' }}
            </h2>
            <p class="text-sm text-gray-500">
                Selamat datang di sistem Posyandu Pintar
            </p>
        </div>

        <!-- ISI -->
        <div class="bg-white rounded-2xl shadow p-6">
            @yield('content')
        </div>

    </main>

</div>

</body>
</html>