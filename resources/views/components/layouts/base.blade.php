<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('landing-kit.app_name', config('app.name')) }} — {{ config('landing-kit.tagline') }}</title>
    <meta name="description" content="{{ config('landing-kit.description') }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ config('landing-kit.logo_path') }}">
    <link rel="apple-touch-icon" href="{{ config('landing-kit.logo_path') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="relative min-h-screen overflow-x-clip antialiased">
    {{ $slot }}
</body>
</html>
