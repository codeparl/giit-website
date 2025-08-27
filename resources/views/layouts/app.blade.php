<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/favicon/apple-touch-icon.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon/favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{asset('images/favicon/favicon-16x16.png')}}">
<link rel="manifest" href="{{ asset('images/favicon/site.webmanifest') }}">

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
    <meta name="description" content="At Gi-IT, Makerere, we don’t just prepare you for a job—we equip you for lifelong success. Our certificate, diploma, and joint degree programs combine hands-on skills, entrepreneurial thinking, and modern adaptability to meet today’s industry demands and tomorrow’s opportunities. Gi-IT is a leading talent development institution in Kampala, empowering individuals, enterprises, and institutions with the skills needed to thrive nationally and globally.">
<!-- Primary Meta Tags -->
<meta name="title" content="Global Institute of Information Technology and Business (Gi-IT), Makerere">
<meta name="description" content="At Gi-IT, Makerere, we don’t just prepare you for a job—we equip you for lifelong success. Our certificate, diploma, and joint degree programs combine hands-on skills, entrepreneurial thinking, and modern adaptability to meet today’s industry demands and tomorrow’s opportunities. Gi-IT is a leading talent development institution in Kampala, empowering individuals, enterprises, and institutions with the skills needed to thrive nationally and globally.">
<meta name="keywords" content=" global, institute,technology, information, Gi-IT, Makerere, certificate programs, diploma programs, joint degree programs, IT training, business training, talent development, skills development, Kampala, entrepreneurship, hands-on skills, lifelong success">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:url" content="https://www.giit.ac.ug/">
<meta property="og:title" content="Global Institute of Information Technology and Business (Gi-IT), Makerere">
<meta property="og:description" content="At Gi-IT, Makerere, we don’t just prepare you for a job—we equip you for lifelong success. Our certificate, diploma, and joint degree programs combine hands-on skills, entrepreneurial thinking, and modern adaptability to meet today’s industry demands and tomorrow’s opportunities. Gi-IT is a leading talent development institution in Kampala, empowering individuals, enterprises, and institutions with the skills needed to thrive nationally and globally.">
<meta property="og:image" content="https://www.giit.ac.ug/images/giit-logo.png">

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="https://www.giit.ac.ug/">
<meta property="twitter:title" content="Global Institute of Information Technology and Business (Gi-IT), Makerere">
<meta property="twitter:description" content="At Gi-IT, Makerere, we don’t just prepare you for a job—we equip you for lifelong success. Our certificate, diploma, and joint degree programs combine hands-on skills, entrepreneurial thinking, and modern adaptability to meet today’s industry demands and tomorrow’s opportunities. Gi-IT is a leading talent development institution in Kampala, empowering individuals, enterprises, and institutions with the skills needed to thrive nationally and globally.">
<meta property="twitter:image" content="https://www.giit.ac.ug/images/giit-logo.png">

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


    <link rel="stylesheet" href="js/semantic/semantic.min.css">
    @stack('head.styles.owl')
    @stack('head.styles.general')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('gsap')
    @stack('head.styles.accordion')
    @stack('head.styles.calender')
    @stack('swiper')
     <style>

        .whatsapp-btn {
            position: fixed;
            z-index: 9999999999;
            right: -50px;

            transform: translateY(-50%) rotate(-90deg);
            background-color: {{ $siteData['theme'] }};
            color: white;
            padding: 10px 15px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease-in-out;
        }

        .whatsapp-btn:hover {
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.4);
            background-color: {{ $siteData['theme'] }};
        }

        .whatsapp-btn img {
            width: 20px;
            height: 20px;
            margin-right: 10px;
        }
    </style>
</head>

<body id="section_1" class="font-sans antialiased overflow-y-auto">
    @stack('head.js')
    @stack('head.js.slick')

    <div class="min-h-screen w-full relative overflow-y-auto">
        @include('layouts.header')

        <!-- Page Heading -->
        @isset($header)
            <header id="site_header" class="bg-white shadow">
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

<a href="https://wa.me/{{ __('school.whatsApp') }}" class="whatsapp-btn top-[80%] md:top-[70%]" target="_blank">

         <i class="fab fa-whatsapp fa-lg px-2  "></i>
        Chat with Us
    </a>

</body>

</html>
