<div>
<div class=" w-full !mt-10  mx-auto text-center z-[1] ">
    <h1 class="heading text-lg md:text-3xl font-notobold flex justify-center items-center wow fadeInUp  mb-6  text-giit">
        <span> Explore our programs </span>
    </h1>
    {{-- <p class="prose font-notoligter  wow fadeInUp text-xl text-giit mx-auto w-full lg:text-2xl">
        We realize how important it is for you to get into your chosen career as soon as possible. That’s why we offer accelerated programs designed to help you get a diploma in as little as 18 months, a certificate in 9 months and a range of short professional courses within 12 weeks.
    </p> --}}

    <div class="flex  w-full lg:w-[90%] flex-wrap mx-auto justify-center items-stretch  lg:space-x-8 ">
        @php
        $class = "bg-white !m-[5px]  !w-[30%] hover-zoom";
        @endphp
        @foreach (loadJson('courses') as $name => $course)
        @if ($loop->index >= 3)
        @break
        @endif
        <div class=" my-5  hover-zoom  rounded-lg w-[300px]  bg-base-100 shadow-md shadow-gray-300 hover:translate-y-[-10px] hover:shadow-xl transition-all duration-500">
            <div style="background-image: url({{ asset('images/'.$course['image']) }})"
            class="w-full bg-cover rounded-t-lg bg-center h-[250px] border-b-[5px] border-giit"
            >
            </div>
            <div class="py-5 px-3 text-center w-full md:text-left">
              <h2 class="heading text-lg">{{$course['title']}}</h2>
              <p class=" text-center md:text-left">{{$course['text']}}</p>
            </div>
            <div>
                <x-button url="{{ route($course['name']) }}" classes="!bg-giit hover:!text-giit hover:!bg-transparent text-white border-0" />
            </div>
        </div>
        @endforeach


    </div>
</div>
</div>
