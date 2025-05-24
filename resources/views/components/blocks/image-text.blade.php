@props(['title'=>'','text'=>'','image'=>''])
<div
        class="image_text section_block  md:!mt-0 justify-center">
        <div class="min-h-[200px] w-full lg:w-[50%]">
         {{ $slot }}
        </div>
        <div style="background-image: url({{ asset('images/bg/global.jpg') }})"
            class="w-full lg:w-[50%] py-[200px] bg-no-repeat bg-cover ">

        </div>
    </div>
