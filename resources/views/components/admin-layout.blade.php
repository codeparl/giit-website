@props(['title' => 'Gi-IT Dashboard'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/favicon/apple-touch-icon.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon/favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{asset('images/favicon/favicon-16x16.png')}}">
<link rel="manifest" href="{{ asset('images/favicon/site.webmanifest') }}">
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

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="js/semantic/semantic.min.css">
    <script src="js/jquery.js"></script>
    <script src="js/semantic/semantic.min.js"></script>
    <link rel="stylesheet" href="{{ asset('js/quill.css') }}">
    <link rel="stylesheet" href="{{ asset('js/quill-better-table.css') }}">
<script src="{{ asset('js/quill.js') }}"></script>
<script src="{{ asset('js/quill-better-table.min.js') }}"></script>
<script src="{{ asset('js/DynamicQuillTools.js') }}"></script>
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
