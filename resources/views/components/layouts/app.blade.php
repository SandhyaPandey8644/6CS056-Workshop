<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Training Institute Management System') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-gray-50">

    @include('partials.navbar')

    <main class="flex-1 w-full">
        <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

            <x-alert />

            {{ $slot }}

        </div>
    </main>

    @include('partials.footer')

</body>

</html>
