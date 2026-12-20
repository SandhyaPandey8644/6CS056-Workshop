<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Training Institute Management System')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-gray-50">

    @include('partials.navbar')

    <main class="flex-1 w-full">
        <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

            @if(session('success'))
                @include('components.alert', [
                    'type' => 'success',
                    'message' => session('success')
                ])
            @endif

            @yield('content')

        </div>
    </main>

    @include('partials.footer')

</body>
</html>
