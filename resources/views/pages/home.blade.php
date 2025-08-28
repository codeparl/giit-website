<x-app-layout>
   @section('title')
     {{ config('app.name', 'giit') }} |  {{ config('app.title', 'giit') }}
   @endsection
    @push('head.styles')
        <style>
            .pattern-a {
                background-color: #733f70;
                background-image: url({{ asset('images/pattern-anim.gif') }})
            }

            .shapedividers_com-5811 {
                overflow: hidden;
                position: relative;
            }

            .shapedividers_com-5811::before {
                content: '';
                font-family: 'shape divider from ShapeDividers.com';
                position: absolute;
                bottom: -1px;
                left: -1px;
                right: -1px;
                top: -1px;
                z-index: 3;
                pointer-events: none;
                background-repeat: no-repeat;
                background-size: 100% 90px;
                background-position: 50% 0%;
                background-image: url('data:image/svg+xml;charset=utf8, <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 35.28 2.17" preserveAspectRatio="none"><path d="M0 .5c3.07.55 9.27-.42 16.14 0 6.88.4 13.75.57 19.14-.11V0H0z" fill="%23fbd8c2"/><path d="M0 1c3.17.8 7.29-.38 10.04-.55 2.75-.17 9.25 1.47 12.67 1.3 3.43-.17 4.65-.84 7.05-.87 2.4-.02 5.52.88 5.52.88V0H0z" opacity=".5" fill="%23fbd8c2"/><path d="M0 1.85c2.56-.83 7.68-.3 11.79-.42 4.1-.12 6.86-.61 9.58-.28 2.73.33 5.61 1.17 8.61 1 3-.19 4.73-.82 5.3-.84V.1H0z" opacity=".5" fill="%23fbd8c2"/></svg>');
            }

            @media (min-width:768px) {
                .shapedividers_com-5811::before {
                    background-size: 100% 90px;
                    background-position: 50% 0%;
                }
            }

            @media (min-width:1025px) {
                .shapedividers_com-5811::before {
                    bottom: -0.1vw;
                    left: -0.1vw;
                    right: -0.1vw;
                    top: -0.1vw;
                    background-size: 105% 63px;
                    background-position: 50% 0%;
                    background-image: url('data:image/svg+xml;charset=utf8, <svg preserveAspectRatio="xMidYMax slice" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2000 73"><g fill="%23ffffff"><path d="M2000 0v14c-6 0-11 2-16 6a48 48 0 00-4 7 46 46 0 01-3 3c-3 4-6 6-10 6l-12-3c-4 0-6 4-8 7s-5 7-8 8c-4 1-8-1-12-3l-2-2a23 23 0 00-14-2 29 29 0 00-14 6l-3 2-12 15-12-15c-5-4-11-7-17-8a23 23 0 00-13 2c-5 3-10 7-15 5-3-1-6-5-8-8s-4-7-8-7-8 3-11 3c-5 0-8-2-11-6l-1-1-6-9c-5-5-11-6-18-6a26 26 0 01-5-1 27 27 0 01-6 1c-6 0-13 1-17 6l-6 8-2 2c-2 4-6 6-10 6s-7-3-11-3-7 4-9 7-4 7-8 8a10 10 0 01-6-1l-8-4a23 23 0 00-13-2 29 29 0 00-13 5 38 38 0 00-4 3l-13 15-12-15c-5-4-10-7-17-8a23 23 0 00-13 2c-5 3-9 7-14 5-4-1-6-4-8-8s-5-7-9-7-7 3-11 3-8-2-11-6l-1-1-6-9c-5-5-11-6-18-6a26 26 0 01-5-1 27 27 0 01-6 1c-6 0-13 1-17 6a52 52 0 00-5 7l-2 3c-3 4-7 6-11 6s-7-3-11-3-7 4-9 7-4 7-8 8-8-2-12-4l-2-1a23 23 0 00-13-2 30 30 0 00-15 7l-2 1-12 15-13-15c-5-4-10-7-17-8a23 23 0 00-13 2l-1 1c-4 2-8 5-13 4-4-1-6-5-8-8s-5-7-9-7-7 3-11 3-8-2-10-6l-1-1-7-9c-4-5-11-6-17-6a26 26 0 01-6-1 27 27 0 01-5 1c-7 0-13 1-18 6l-6 9-1 1c-3 4-7 6-11 6-3 0-7-3-11-3s-6 4-8 7-5 7-8 8-6 0-9-1l-6-4a23 23 0 00-13-2 29 29 0 00-14 6 41 41 0 00-3 2l-12 15-12-15h-1c-4-4-10-7-16-8a23 23 0 00-10 1 22 22 0 00-4 1c-4 3-9 7-14 5-3-1-6-5-8-8s-5-7-8-7l-11 3c-5 0-8-2-11-6l-2-2a70 70 0 00-5-8c-5-5-11-6-18-6a26 26 0 01-5-1 27 27 0 01-6 1c-7 0-13 1-18 6a62 62 0 00-5 8l-2 2c-2 4-6 6-10 6s-8-3-11-3-7 4-9 7-4 7-8 8c-5 2-10-2-14-5h-2a23 23 0 00-12-2 30 30 0 00-17 8l-12 15-12-15-2-2a30 30 0 00-15-6 23 23 0 00-13 2l-4 2c-4 2-7 4-10 3-4-1-6-5-9-8s-4-7-8-7-7 3-11 3-8-2-11-6l-1-1-6-9c-5-5-11-6-18-6a26 26 0 01-5-1 27 27 0 01-6 1c-6 0-13 1-17 6l-6 9-2 1c-2 4-6 6-10 6s-7-3-11-3-7 4-9 7-4 7-8 8-7-1-11-3l-3-2a23 23 0 00-13-2 30 30 0 00-16 7l-1 1-12 15-13-15-1-1c-5-4-10-7-16-7a23 23 0 00-13 2c-5 3-9 7-14 5-4-1-6-4-8-8s-5-7-9-7-7 3-11 3-8-2-10-6l-3-2a58 58 0 00-5-8c-4-5-11-6-17-6a26 26 0 01-6-1 27 27 0 01-5 1c-7 0-13 1-18 6a56 56 0 00-5 7l-2 3c-3 4-7 6-11 6s-7-3-11-3-6 4-8 7-5 7-9 8-9-2-14-5a23 23 0 00-13-2 30 30 0 00-15 7l-2 1-12 15-12-15-2-1c-4-4-10-7-15-7a23 23 0 00-14 2l-2 1c-4 3-8 5-12 4s-6-5-8-8-5-7-9-7-7 3-11 3-8-2-10-6l-1-1-6-9c-5-5-11-6-18-6a26 26 0 01-6-1 27 27 0 01-5 1c-7 0-13 1-18 6l-6 9-1 1c-3 4-6 6-10 6l-12-3c-4 0-6 4-8 7s-4 7-8 8-7 0-10-2l-4-3a23 23 0 00-14-2 29 29 0 00-14 6l-3 2-12 15-12-15h-1c-5-4-10-7-16-8a23 23 0 00-11 1l-2 1c-5 2-10 6-15 5-3-1-6-5-8-8s-4-7-8-7-8 3-11 3c-4 0-8-2-11-6l-2-2a65 65 0 00-5-8c-5-5-11-6-18-6l-7-1V0z"/><path d="M1287 64l8-6-3-9h-10l-4 9 9 6zM1255 53l13-9-5-16h-17l-5 16 14 9zM1539 64l8-6-3-9h-10l-3 9 8 6zM1411 70l11-7-4-13h-13l-4 13 10 7zM1507 53l13-9-5-16h-16l-6 16 14 9zM1789 68l8-6-3-10h-11l-3 10 9 6zM1667 69l8-6-3-9h-10l-3 9 8 6zM1757 57l13-10-5-16h-17l-5 16 14 10zM1853 70l9-6-4-10h-10l-3 10 8 6zM1912 73l12-8-5-14h-14l-5 14 12 8zM1062 72l-8-6 3-10h10l3 10-8 6zM1005 42l-10-7 4-12h12l4 12-10 7zM955 61l-7-5 3-8h9l2 8-7 5zM1097 71l-11-9 4-13h14l5 13-12 9zM726 62l-9-6 4-9h10l3 9-8 6zM850 69l-8-6 3-10h10l3 10-8 6zM753 47l-11-9 4-13h14l5 13-12 9zM474 65l-8-6 3-10h11l3 10-9 6zM598 71l-8-6 3-10h10l3 10-8 6zM502 49l-11-8 4-13h14l5 13-12 8zM281 66l8-6-3-10h-10l-3 10 8 6zM253 50l12-8-5-14h-14l-4 14 11 8zM97 70l7-4-3-8h-8l-3 8 7 4zM49 62l9-7-3-11H43l-3 11 9 7z"/></g></svg>');
                }
            }

            @media (min-width:2100px) {
                .shapedividers_com-5811::before {
                    background-size: 105% calc(2vw + 63px);
                }
            }
        </style>
    @endpush
    {{-- build home slideshow  --}}
    @php
        $options = [
            'autoplay' => true,
            'fade' => false,
            'arrows' => false,
            'dots' => false,
            'lazyLoad' => 'progressive',
        ];
    @endphp
    <x-slideshow :options="$options" id="header_slide"
        class="h-[70vh] relative top-[0]  !m-0 py-0 flex flex-col  justify-center  items-stretch bg-gray-300 ">

        @foreach (loadJson('slides/header') as $slide)
            <div class="header-slide-{{ $loop->index + 1 }} w-full my-0 py-0  h-[71vh] relative  overflow-hidden">
                <div class="content flex  space-x-0  items-stretch justify-between  absolute top-0 bottom-0 w-full">

                    <div class=" w-full lg:w-[50%]   bg-cover bg-no-repeat"
                        style="background-image: url({{ asset($slide['image']) }})">
                    </div>

                    <div class="w-full  shadow-[-10px_0_20px_#481a568b]
                    z-0 before:w-full  before:hidden  before:bg-giit-600 before:opacity-90  lg:before:block
                    before:absolute before:top-0 before:bottom-0
                    absolute h-full lg:h-auto lg:relative lg:w-[50%] px-3 bg-black/75 lg:bg-giit text-white flex flex-col space-y-10 items-center justify-center

                    after:absolute after:w-full after:hidden lg:after:block after:h-full after:bottom-0  after:z-[1]
                   after:bg-gradient-to-b after:from-[#73298a] after:to-[#481a5661]
                    ">
                    <div    class="absolute hidden  opacity-20  lg:block bottom-0 top-0 w-full h-full" style="background-image: url({{ asset('images/temple.svg') }})"></div>
                        <div class="z-[2] ">


                            <h1
                                class="text-xl  md:text-3xl lg:px-5 uppercase text-center w-full text-white lg:text-orange-300 font-notobold">
                                {!! $slide['title'] !!}</h1>
                            <p
                                class="lg:text-xl min-w-full prose lg:px-5 py-5 lg:py-11  text-center text-white leading-snug font-notoligter ">
                                {!! $slide['text'] !!}</p>

                            <div
                                class="flex flex-col lg:flex-row text-white items-center mt-7 justify-center space-y-5 lg:space-y-0 lg:space-x-6  w-full ">
                                <a class="button rounded-md basic w-[250px] lg:w-auto text-center py-2 text-sm border-white"
                                    href="{{ $slide['action']['url'] }}">{{ $slide['action']['url_text'] }}</a>

                                <a class="button font-notobold basic text-giit rounded-md bg-orange-300  w-[250px] lg:w-auto text-center py-2 text-sm  border-white  "
                                    href="{{ route('application') }}">Apply Now</a>

                            </div>
                        </div>
                    </div>

                </div>


            </div>
        @endforeach

    </x-slideshow>
    {{-- build the marquee text for news announcements --}}
    <div class=" relative min-h-[40px] my-0 overflow-hidden md:block w-full  bg-giit-800 lg:bg-gray-800">
        <x-header.marquee :text="$siteData['marquee']" />
    </div>

    {{-- add campany info  --}}
    <div id="about-first" >
        <x-itembox />
    </div>

    <div id="whoweare" style="background-image: url({{ asset('images/map-dotted.png') }}); "
        class="bg-giit/10  bg-opacity-20 relative
        before:absolute before:bg-giit-orange/5 h-full before:z-[1] before:w-full before:top-0 before:h-full   before:bottom-0
         ">
        <div
            class="md:pt-[50px] py-10 bg-giit/95 text-white pb-[10px] z-[1] flex flex-col sm:px-7 px-3 lg:px-0 items-start lg:items-center lg:justify-center relative  text-left lg:text-center mx-auto w-full lg:w-[75%] xxl:w-[50%]">
            <h2 class="text-2xl w-full lg:text-center  shadow-inner font-notobold py-3 uppercase lg:text-4xl">Get ready for the future!</h2>
            <p class="font-notolight   lg:px-3 text-lg lg:text-xl leading-8">
                At <strong>Gi-IT</strong>, Makerere, we don’t just prepare you for a <strong>job</strong>—we equip you for <strong>lifelong success</strong>. Our <strong>certificate</strong>, <strong>diploma</strong>, and <strong>joint degree programs</strong> combine <strong>hands-on skills</strong>, <strong>entrepreneurial thinking</strong>, and <strong>modern adaptability</strong> to meet today’s <strong>industry demands</strong> and tomorrow’s <strong>opportunities</strong>.

<br><strong>Gi-IT</strong> is a leading <strong>talent development institution</strong> in <strong>Kampala</strong>, empowering <strong>individuals</strong>, <strong>enterprises</strong>, and <strong>institutions</strong> with the <strong>skills</strong> needed to thrive <strong>nationally</strong> and <strong>globally</strong>.
            </p>
            <x-button url="{{ route('menu.top.about') }}" text="Find out more" class="lg:text-center justify-start lg:justify-center " classes=" !border-giit  !bg-giit  hover:!bg-giit cliped !text-white" />
        </div>
    </div>

    @include('partials.programs')

    <div id="applynow" class="image_text section_block">
        <div
            class=" before:absolute pattern-a before:z-[0] before:w-full before:top-0 before:h-full   before:bottom-0
        w-full lg:w-[50%] bg-giit bg-top bg-cover bg-no-repeat md:py-[120px] relative ">
            <div class="z-[1] relative text-left px-4 lg:pl-[140px] lg:pr-[50px] text-white ">
                <h2 class="text-xl  md:text-2xl lg:text-4xl text-orange-300 font-notobold py-4">APPLY TODAY (ITS FAST, SIMPLE &
                    CREDIBLE)</h2>
                <p class="text-xl text-left  md:px-0 leading-9">
                    Gi-IT Offers career-oriented programs for motivated students who seek academic excellence, personal
                    growth, and professional success.
                    Apply online or in person at our campuses: Kampala at Haruna Towers Wandegeya and in Jinja City at
                    Light Arcade Plot 80, Main Street.
                </p>

                <x-button url="{{ route('application') }}" text="Apply Now" classes="hover:!text-giit" class="justify-start  font-notomedium !text-left" />
            </div>
        </div>
        <div style="background-image: url({{ asset('images/bg/global.jpg') }})"
            class="w-full lg:w-[50%]  bg-no-repeat bg-cover ">

        </div>
    </div>


    <div style="background-image: url({{ asset('images/bg/graduation.jpg') }})"
        class="bg-cover relative bg-fixed bg-center w-full
     before:absolute before:bottom-0 before:w-full before:h-full before:top-0 z-0
     flex justify-between flex-col lg:flex-row
     border-t-8 border-[#FDBA74]
     ">
        <div class="">

        </div>
        <div class="flex bg-cover  pattern45 px-4 lg:px-10 bg-red-500 relative flex-col z-[1] w-full md:w-[45%]">

            <div class="w-full lg:w-[75%] border-giit   border-b-2 py-5">
                <h2 class="heading py-4 font-notobold text-giit px-0 text-2xl">COURSE DURATION</h2>
                <p class="leading-7 text-lg font-notolight">Our Diploma and Certificate Programs run for two years as required by the National
                    Council for Higher Education (NCHE) and are examined by UBTEB and DIT.</p>
            </div>

            <div class="w-full lg:w-[75%]  border-giit border-b-2 py-5">
                <h2 class="heading py-4 font-notobold text-giit px-0 text-3xl"> WHEN DO I APPLY?</h2>
                <p class="leading-7 text-lg font-notolight">
                    We have three intakes in a year: January, May and September. Admissions are open any time. Call or
                    WhatsApp +256776945602 for inquiries. </p>
            </div>

            <div class="w-full lg:w-[75%]   py-5">
                <h2 class="heading py-4 font-notobold text-giit px-0 text-3xl">HOW CAN I APPLY?</h2>
                <p class="leading-7 text-lg font-notolight">
                    Apply online or in person at our campuses: Kampala at Haruna Towers Wandegeya and in Jinja City at
                    Light Arcade Plot 80, Main Street.
                </p>
            </div>

        </div>


    </div>

    @include('partials.stories')

    @include('partials.director')
   @include('partials.fan-fact')

    @include('partials.news')
    @include('partials.featured-events')

      @include('pages.partials.contact')

    <x-image-scroller>

        @foreach (loadJson('slides/partners') as $slide)
            <a href="{{ $slide['url'] }}" target="_blank"
                class="px-4 slider__item partners-slide-{{ $loop->index + 1 }} ">
                <img src="{{ asset('images/' . $slide['image']) }}" alt="{{ $slide['text'] }}">
            </a>
        @endforeach

    </x-image-scroller>

</x-app-layout>
