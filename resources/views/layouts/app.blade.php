<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">
    <nav class="bg-white shadow px-6 py-4">
        <div class="mx-auto flex items-center justify-between">

            <div class="text-xl font-bold text-gray-800">
                Absensi App
            </div>
            <div class="space:beetwen">
                @if (auth()->user()->role === 'guru')
                    <h1 class="text-3xl font-bold text-gray-800">MANAJEMEN DATA ABSENSI</h1>
                @endif
                @if (auth()->user()->role !== 'guru')
                    <h1 class="text-3xl font-bold text-gray-800">DATA ABSENSI</h1>
                @endif
            </div>

            <div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button
                        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white font-medium rounded-lg shadow transition duration-200"
                        action="submit">logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto p-6">
        @yield('content')
    </div>
</body>

</html>
