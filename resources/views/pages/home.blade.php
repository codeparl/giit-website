<x-app-layout>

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
        class="h-[70vh] relative top-[0]   flex flex-col justify-center  items-stretch bg-gray-300">

        @foreach (loadJson('slides/header') as $slide)
            <div class="header-slide-{{ $loop->index + 1 }} w-full h-[70vh] relative  overflow-hidden">
                <div class="content flex  space-x-0  items-stretch justify-between  absolute top-0 bottom-0 w-full">

                    <div class=" w-full lg:w-[50%]  bg-cover bg-no-repeat"
                        style="background-image: url({{ asset('images/' . $slide['image']) }})">
                    </div>

                    <div class="w-full before-pattern-bg

                    z-0 before:w-full before:hidden lg:before:block
                    before:absolute before:top-0 before:bottom-0
                    absolute h-full lg:h-auto lg:relative lg:w-[50%] px-3 bg-black/50 lg:bg-giit text-white flex flex-col space-y-10 items-center justify-center">
                        <div class="z-[1] ">


                    <h1 class="text-xl  md:text-3xl lg:px-5 uppercase text-center w-full text-white lg:text-orange-300 font-notobold">
                            {!! $slide['title'] !!}</h1>
                        <p class="lg:text-xl min-w-full lg:px-5 py-5 lg:py-11 prose text-center text-white leading-snug font-notoligter ">{!! $slide['text'] !!}</p>


                        <div class="flex flex-col lg:flex-row text-white items-center mt-7 justify-center space-y-5 lg:space-y-0 lg:space-x-6  w-full ">
                            <a class="button basic w-[250px] lg:w-auto text-center py-2 text-sm border-white"
                                href="{{ $slide['action']['url'] }}">{{ $slide['action']['text'] }}</a>
                            <a class="button basic w-[250px] lg:w-auto text-center py-2 text-sm  border-white " href="#">Find your program</a>
                            <a class="button basic w-[250px] lg:w-auto text-center py-2 text-sm  border-white  " href="#">Apply Now</a>

                        </div>
                    </div>
                    </div>

                </div>


            </div>
        @endforeach

    </x-slideshow>
    {{-- build the marquee text for news announcements --}}
    <div class=" relative min-h-[40px] overflow-hidden md:block w-full  bg-giit-800 lg:bg-gray-800">
        <x-header.marquee :text="$siteData['marquee']" />
    </div>

    {{-- add campany info  --}}
    <div id="about-first">
        <x-itembox
        title="Gi-IT Accelerated Programs"
        text="We realize how important it is for you to get into your chosen career as soon as possible. That’s why we offer accelerated programs designed to help you get a diploma in as little as 18 months, a certificate in 9 months and a range of short professional courses within 12 weeks."
         />
    </div>

    <div id="">

    </div>



</x-app-layout>
