<x-page page="about">

    @php
        $data = loadJson('pages/about');
        $firstImage = $data['overview']['images'][0];
    @endphp
    <div class="flex w-full lg:w-[85%] p-0 my-10 mx-auto flex-col md:flex-row justify-between ">

        <div class="w-full  md:w-[40%] border-l-8 border-giit p-4">
            <h2 class="heading text-4xl py-3">Overview</h2>
            @foreach ($data['overview']['text'] as $item)
                <h2 class="heading py-3">{{ $item['title'] }}</h2>
                <p class="prose !leading-5 {{ $loop->last ? '' : 'border-b' }} border-dotted py-2 border-giit">
                    {{ $item['content'] }}</p>
            @endforeach

        </div>

        <div class="w-full md:w-[55%] p-2 md:p-5 flex- flex-col space-y-4">

            <div style="background-image: url({{ asset('images/' . $firstImage) }})"
                class="bg-cover md:rounded-lg bg-no-repeat h-[400px] w-full "></div>

            <div class="flex flex-col md:flex-row justify-between items-center">
                @foreach ($data['overview']['images'] as $item)
                    @if (!$loop->first)
                        <div style="background-image: url({{ asset('images/' . $item) }})"
                            class="bg-cover bg-no-repeat md:rounded-lg h-[300px] w-full sm:w-[49%]"></div>
                    @endif
                @endforeach
            </div>
        </div>


    </div>
    <div class=" w-full p-5 bg-giit  ">
        <div class="w-full lg:w-[85%] mx-auto flex md:space-x-3 flex-col justify-center md:flex-row">
            @foreach ($data['mission'] as $item)
                <div
                    class="w-full my-4 md:my-0 md:w-[300px] border-r-8 border-giit shadow-md px-5 py-3 min-h-[200px] md:-mt-[50px] bg-white rounded-xl border ">
                    <h2 class="heading py-3">{{ $item['title'] }}</h2>
                    <div class="prose border-b  py-2 border-giit">{!! $item['content'] !!}</div>

                </div>
            @endforeach
        </div>
    </div>

    <section class="w-full mt-20  mx-auto flex  flex-col justify-between flex-wrap lg:flex-row">
        <div style="background-image: url({{ asset('images/' . $data['objectives']['image']) }})"
            class="bg-cover relative  bg-no-repeat min-h-[500px] w-full lg:w-[55%] ">
            <x-youtube-overlay id="about_video" :image="asset('images/' . $data['video']['image'])" :url="$data['video']['url']" />
        </div>

        <div class="flex bg-cover   px-4 lg:px-10 bg-gray-800 relative flex-col z-[1] w-full lg:w-[45%]">
            @foreach ($data['objectives']['text'] as $item)
                <div class="w-full lg:w-[75%] border-giit {{ !$loop->last ? 'border-b-2' : '' }}     py-5">
                    <h2 class="heading py-4 font-notobold text-white px-0 text-2xl">{{ $item['title'] }}</h2>
                    <p class="leading-7 text-white text-lg font-notolight">{{ $item['content'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

  <div id="whoweare" style="background-image: url({{ asset('images/teeam-u.jpg') }}); "
        class="bg-black/55  relative
        before:absolute before:bg-white/80 h-full before:z-[1] before:w-full before:top-0 before:h-full   before:bottom-0
         ">
        <div
            class="md:pt-[100px] pb-[50px] z-[1]    flex flex-col sm:px-7 px-3 lg:px-0 items-start lg:items-center justify-center relative  text-left lg:text-center mx-auto w-full lg:w-[75%] xxl:w-[50%]">
            <h1 class="text-2xl shadow-inner font-notobold py-7 text-giit uppercase lg:text-6xl">Our Joint programs</h1>
            <h2 class="text-2xl font-notobold " >Join our joint program with Team University</h2>
            <p class="font-notolight lg:px-3 text-lg lg:text-xl !leading-9">
                Gi-IT is a leading talent development institution, building skilled manpower pool for national and
                global industry requirements. Gi-IT is among Kampala’s leading talent development companies offering
                learning solutions to individuals, enterprises and institutions across the nation.
            </p>
            <x-button url="{{ url('academic-programs') }}" text="Explore Academic Programs" classes="  !border-giit !bg-giit  hover:!bg-giit  !text-white" />
        </div>
    </div>


    <section class="w-full relative p-5">
        <div class=" w-[270px]  rounded-t-lg relative z-[1] text-center bg-white mx-auto p-2 -mt-[50px]">
            <h1 class="heading">GLOBAL INSTITUTE STAFF</h1>
        </div>

        <x-carousel x-data="{}"  name="staff" id="giit-staff" class="w-full mt-5 mx-auto md:w-[75%]">
            @each('components.staff.staff',App\Models\Staff::get(),'staff')
        </x-carousel>
    </section>


</x-page>
