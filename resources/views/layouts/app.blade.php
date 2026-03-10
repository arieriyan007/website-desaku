<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sistem Informasi Desa</title>
    @vite('resources/css/app.css')
    @livewireStyles()
</head>
<body class="bg-gray-100">
    
    <nav class="bg-green-700 p-4 text-lg">
        <div class="max-w-7xl mx-auto">
            <a href="/" class="font-bold text-lg">Portal Desa</a>
            <a href="/desa" class="ml-6">Desa</a>
        </div>
    </nav>

    @yield('content')

    @livewireScripts()
    
    {{-- script Alpain.js --}}
    <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>