<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIMLAB-RPL</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    <nav class="bg-slate-800 text-white">
        <div class="max-w-5xl mx-auto px-4 py-3 flex gap-4">
            <a href="{{ route('dashboard') }}" class="font-bold">SIMLAB-RPL</a>
            <a href="{{ route('barang.index') }}">Inventaris</a>
        </div>
    </nav>
    <main class="max-w-5xl mx-auto p-4">
        @if (session('success'))
            <div class="mb-4 p-3 rounded bg-emerald-100 text-emerald-800">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>