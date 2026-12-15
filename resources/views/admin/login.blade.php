<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | CoffeeSpace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f5f1eb] min-h-screen flex items-center justify-center">

    <div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-lg">

        <h1 class="text-3xl font-bold text-center text-[#5a4b6b] mb-2">
            CoffeeSpace Admin
        </h1>

        <p class="text-gray-500 text-center mb-6">
            Login untuk masuk dashboard admin
        </p>

        @if(session('error'))
            <div class="bg-red-100 text-red-600 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <div class="mb-4">
                <label class="block mb-2 font-medium">
                    Email
                </label>

                <input type="email"
                       name="email"
                       class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#cca0b6]"
                       required>
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-medium">
                    Password
                </label>

                <input type="password"
                       name="password"
                       class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#cca0b6]"
                       required>
            </div>

            <button type="submit"
                    class="w-full bg-[#5a4b6b] hover:bg-[#493b58] text-white py-3 rounded-lg transition">
                Login Admin
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="/"
               class="text-[#5a4b6b] hover:underline">
                ← Kembali ke Website
            </a>
        </div>

    </div>

</body>
</html>