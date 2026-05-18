<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Posyandu Pintar</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-green-100 via-white to-blue-100">

    <!-- CARD -->
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-10">

        <!-- TITLE -->
        <h1 class="text-3xl font-bold text-center text-green-600 mb-2">
            Posyandu Pintar
        </h1>

        <p class="text-center text-gray-500 mb-8">
            Login untuk melanjutkan
        </p>

        <!-- FORM -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- EMAIL -->
            <div>
                <label class="text-sm text-gray-600">Email</label>
                <input type="email"
                       name="email"
                       required
                       class="w-full mt-2 px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>

            <!-- PASSWORD -->
            <div>
                <label class="text-sm text-gray-600">Password</label>
                <input type="password"
                       name="password"
                       required
                       class="w-full mt-2 px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>

            <!-- BUTTON -->
            <button type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-xl font-semibold transition">
                Login
            </button>

        </form>

        <!-- FOOTER -->
        <p class="text-center text-sm text-gray-500 mt-6">
            © 2026 Posyandu Pintar
        </p>

    </div>

</body>
</html>