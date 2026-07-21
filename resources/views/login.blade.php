<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-lg shadow-md w-96">

        <h2 class="text-2xl font-bold text-center mb-6">
            Login
        </h2>


        @if(session('error'))
            <div class="bg-red-100 text-red-600 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif


        <form action="/login" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block mb-2">
                    Email
                </label>

                <input 
                    type="email"
                    name="email"
                    class="w-full border rounded px-3 py-2"
                    placeholder="Masukkan email"
                >
            </div>


            <div class="mb-4">
                <label class="block mb-2">
                    Password
                </label>

                <input 
                    type="password"
                    name="password"
                    class="w-full border rounded px-3 py-2"
                    placeholder="Masukkan password"
                >
            </div>


            <button 
                type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                Login
            </button>

        </form>

    </div>

</div>

</body>
</html>