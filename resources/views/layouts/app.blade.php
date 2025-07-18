<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="country" content="Uganda">
    <meta name="city" content="Kampala">
    <meta name="owner" content="{{ config('app.name') }}">
    <meta name="copyright" content="{{ config('app.name') }}">
    <meta name="language" content="en">
    <meta name="countryid" content="UG">
       {!! $og->addSiteName(config('app.name')) !!}
    {!! $og->addSiteType('website') !!}
    {!! $og->addLocale('en_US') !!}
    {!! $og->addThemeColor($siteData['theme']) !!}
    <base href="{{ config('app.url') }}">
    <title> @yield('title') </title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @include('layouts.assets')
    <!-- Scripts -->
    @stack('step-form')
    @stack('head.styles')
    @stack('head.styles.scroller')
    @stack('head.styles.slick')


    {{-- <link rel="stylesheet" href="js/semantic/semantic.min.css"> --}}
    @stack('head.styles.owl')
    @stack('head.styles.general')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('gsap')
    @stack('head.styles.accordion')
    @stack('head.styles.calender')

</head>

<body class="font-sans antialiased overflow-y-auto">
    @stack('head.js')
    @stack('head.js.slick')

    <div class="min-h-screen w-full relative overflow-y-auto">
        @include('layouts.header')

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
        @include('layouts.footer')
    </div>

    <script src="{{ asset('js/gsap.min.js') }}"></script>
    <script src="{{ asset('js/ScrollTrigger.min.js') }}"></script>
    @stack('footer.js.accordion')
    @stack('footer.js.owl')
    @stack('scripts')



</body>

</html>
