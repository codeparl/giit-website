@include('partials.subscribe')
<div class="p-0 mx-auto w-full relative overflow-hidden  before-footer  bg-cover bg-no-repeat bg-center   flex flex-col justify-center ">

    <div class=" w-full mx-auto  block md:flex lg:w-[75%]">

        @php
        $links = [
        'Apply Today'=>route('application'),
        'Request information'=>route('home'),
        'Campus Map'=>route('home')
        ]
        @endphp
        <div class=" font-noto uppercase text-2xl md:text-4xl xxl:text-5xl  w-full md:w-[40%] flex items-center   title py-0 text-giit  ">
            Get started
        </div>
        <div
            class="md:inline-flex  flex-col overflow-hidden py-[10px] lg:flex-row  lg:w-[100%] lg:space-x-4 bg-giit-800 text-white w-full mx-auto my-0 px-2 xl:px-4 justify-center  items-center ">
            @foreach ($links as $text=> $url)
                <x-fbutton class="py-0" :text="$text" :url="$url" />
            @endforeach
        </div>
    </div>
</div>
