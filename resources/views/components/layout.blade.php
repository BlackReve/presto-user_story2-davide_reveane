<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Presto.it' }}</title>
    <link rel="icon" href="{{ asset('media/logo-y.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body>
    <x-navbar />

    {{-- contenuto della pagina --}}
    <main class="main-content">
        {{ $slot }}
    </main>

    <x-footer />

    @livewireScripts
</body>

</html>
