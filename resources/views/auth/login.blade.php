<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded shadow w-96">
    <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>

    @error('email')
        <div class="text-red-500 mb-2">{{ $message }}</div>
    @enderror

    <form action="/login" method="POST">
        @csrf

        <input type="email" name="email" placeholder="Email"
            class="w-full border p-2 mb-3 rounded" required>

        <input type="password" name="password" placeholder="Password"
            class="w-full border p-2 mb-4 rounded" required>

        <button class="bg-blue-500 text-white w-full py-2 rounded">
            Login
        </button>
    </form>

    <p class="text-sm mt-4 text-center">
        Belum punya akun?
        <a href="/register" class="text-blue-500">Register</a>
    </p>
</div>

</body>
</html>
