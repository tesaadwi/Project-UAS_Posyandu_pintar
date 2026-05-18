<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Posyandu Pintar</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-100 via-white to-green-100">

<div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-10">

    <h1 class="text-3xl font-bold text-center text-blue-600 mb-2">
        Posyandu Pintar
    </h1>

    <p class="text-center text-gray-500 mb-8">
        Buat akun baru
    </p>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- NAMA -->
        <div>
            <label class="text-sm text-gray-600">Nama</label>
            <input type="text" name="name" required
                   class="w-full mt-2 px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>

        <!-- EMAIL -->
        <div>
            <label class="text-sm text-gray-600">Email</label>
            <input type="email" name="email" required
                   class="w-full mt-2 px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>

        <!-- ROLE -->
        <div>
            <label class="text-sm text-gray-600">Role</label>
            <select name="role"
                    class="w-full mt-2 px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="orangtua">Orang Tua</option>
                <option value="kader">Kader</option>
            </select>
        </div>

        <!-- PASSWORD -->
        <div>
            <label class="text-sm text-gray-600">Password</label>
            <input type="password" name="password" required
                   class="w-full mt-2 px-4 py-3 border rounded-xl">
        </div>

        <!-- KONFIRMASI PASSWORD -->
        <div>
            <label class="text-sm text-gray-600">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required
                   class="w-full mt-2 px-4 py-3 border rounded-xl">
        </div>

        <hr class="my-4">

        <p class="text-sm font-semibold text-gray-600">
            Data Anak (khusus Orang Tua)
        </p>

        <!-- NAMA ANAK -->
        <div>
            <label class="text-sm text-gray-600">Nama Anak</label>
            <input type="text" name="nama_anak"
                   class="w-full mt-2 px-4 py-3 border rounded-xl">
        </div>

        <!-- TANGGAL LAHIR -->
        <div>
            <label class="text-sm text-gray-600">Tanggal Lahir Anak</label>
            <input type="date" name="tgl_lahir"
                   class="w-full mt-2 px-4 py-3 border rounded-xl">
        </div>

        <!-- BUTTON -->
        <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-semibold transition">
            Register
        </button>

    </form>

    <p class="text-center text-sm text-gray-500 mt-6">
        © 2026 Posyandu Pintar
    </p>

</div>

</body>
</html>