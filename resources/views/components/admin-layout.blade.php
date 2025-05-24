@props(['title'=>'Gi-IT Dashboard'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <base href="{{ config('app.url') }}">
        <title>{{ $title }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @include('layouts.assets')
        <!-- Scripts -->
        @stack('admin.head.styles')
        @stack('admin.head.styles.general')
        <link href="js/accordion.min.css">
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script src="js/jquery.js"></script>
        <script src="js/accordion.min.js"></script>


    </head>
    <body class="font-sans antialiased overflow-y-auto">
        @stack('admin.head.js')
        <div class="min-h-screen w-full relative overflow-y-hidden">
            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>

        </div>

        @stack('admin.footer.js')
    </body>
</html>
