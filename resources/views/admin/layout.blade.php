<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'FlowerWay Admin' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    @include('admin.partials.nav')

    <main class="min-h-screen" style="background-color:#FFF6BF;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl shadow" style="background-color:#D6EEFF;">
                <span style="color:#155e75;">{{ session('success') }}</span>
            </div>
        @endif

        {{ $slot }}

        @include('layouts.footer')
    </div>
</main>
</body>
</html>