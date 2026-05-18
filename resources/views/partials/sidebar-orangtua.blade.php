<nav class="space-y-2 text-sm text-white">

    <!-- DASHBOARD -->
    <a href="{{ route('orangtua.dashboard') }}"
       class="block p-3 rounded-xl hover:bg-green-700 transition">
        🏠 Dashboard Orang Tua
    </a>

    <!-- ANAK -->
    <a href="{{ route('orangtua.anak') }}"
       class="block p-3 rounded-xl hover:bg-green-700 transition">
        👶 Informasi Anak
    </a>

    <!-- IMUNISASI -->
    <a href="{{ route('orangtua.imunisasi') }}"
       class="block p-3 rounded-xl hover:bg-green-700 transition">
        💉 Jadwal Imunisasi
    </a>

    <!-- RIWAYAT -->
    <a href="{{ route('orangtua.riwayat') }}"
       class="block p-3 rounded-xl hover:bg-green-700 transition">
        📈 Riwayat Tumbuh Kembang
    </a>

    <!-- ARTIKEL -->
    <a href="{{ route('orangtua.artikel') }}"
       class="block p-3 rounded-xl hover:bg-green-700 transition">
        📰 Artikel Kesehatan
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