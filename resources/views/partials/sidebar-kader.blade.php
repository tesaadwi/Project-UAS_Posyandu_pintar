<nav class="space-y-2">

    <a href="{{ url('/kader') }}"
       class="block p-3 rounded-xl hover:bg-green-700">
        🏠 Dashboard
    </a>

    <a href="{{ route('kader.pemeriksaan.create') }}"
       class="block p-3 rounded-xl hover:bg-green-700">
        🩺 Input Pemeriksaan
    </a>

    <a href="{{ route('kader.imunisasi.create') }}"
       class="block p-3 rounded-xl hover:bg-green-700">
        💉 Input Imunisasi
    </a>

    <a href="{{ route('balita.index') }}"
       class="block p-3 rounded-xl hover:bg-green-700">
        🧒 Kelola Balita
    </a>

    <a href="{{ route('kader.laporan.bulanan') }}"
       class="block p-3 rounded-xl hover:bg-green-700">
        📊 Laporan Bulanan
    </a>

    <!-- 📅 TAMBAHAN JADWAL POSYANDU -->
    <a href="{{ route('kader.jadwal.index') }}"
       class="block p-3 rounded-xl hover:bg-green-700">
        📅 Jadwal Posyandu
    </a>

    <!-- LOGOUT -->
    <form method="POST" action="{{ route('logout') }}" class="mt-6">
        @csrf

        <button type="submit"
            class="w-full p-3 rounded-xl bg-red-500 hover:bg-red-600 text-white transition">
            Logout
        </button>
    </form>

</nav>