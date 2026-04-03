<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded shadow w-96">
    <h2 class="text-2xl font-bold mb-6 text-center">Register</h2>

    <form action="/register" method="POST">
        @csrf

        <input type="text" name="nama" placeholder="Nama"
            class="w-full border p-2 mb-3 rounded" required>

        <input type="email" name="email" placeholder="Email"
            class="w-full border p-2 mb-3 rounded" required>

        <input type="password" name="password" placeholder="Password"
            class="w-full border p-2 mb-3 rounded" required>

        <select name="role" class="w-full border p-2 mb-4 rounded">
            <option value="murid">Murid</option>
            <option value="guru">Guru</option>
        </select>

        <button class="bg-green-500 text-white w-full py-2 rounded">
            Register
        </button>
    </form>

    <p class="text-sm mt-4 text-center">
        Sudah punya akun?
        <a href="/login" class="text-blue-500">Login</a>
    </p>
</div>

</body>
</html>
