<nav class="space-y-2">

    <!-- DASHBOARD -->
    <a href="{{ route('admin.dashboard') }}"
       class="block p-3 rounded-xl hover:bg-green-700">
        🏠 Dashboard Admin
    </a>

    <!-- DATA BALITA -->
    <a href="{{ route('admin.balita.index') }}"
       class="block p-3 rounded-xl hover:bg-green-700">
        🧒 Data Balita
    </a>

    <!-- DATA KADER -->
    <a href="{{ route('admin.kader.index') }}"
       class="block p-3 rounded-xl hover:bg-green-700">
        👩‍⚕️ Data Kader
    </a>

    
    

    <!-- LAPORAN -->
    <a href="{{ route('admin.laporan.index') }}"
    class="block p-3 rounded-xl hover:bg-green-700">
        📊 Laporan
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