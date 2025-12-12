<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100">

    <div class="min-h-screen flex flex-col justify-center items-center px-4">

        <!-- Card -->
        <div class="w-full max-w-md bg-white shadow-xl rounded-2xl p-8 border border-gray-200">

            <!-- Judul Halaman (Opsional) -->
            @isset($title)
                <h1 class="text-2xl font-bold text-gray-800 text-center mb-6">
                    {{ $title }}
                </h1>
            @endisset

            <!-- Slot breeze (form login/register/forgot password) -->
            {{ $slot }}
        </div>

    </div>

</body>

</html>
