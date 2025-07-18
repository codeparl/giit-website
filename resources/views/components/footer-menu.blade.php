@props(['menu'])
<div class="page-links items-start pt-7 flex flex-col    lg:flex-row  flex-wrap w-full xl:w-[80%]    justify-center mx-auto">

    <div class=" mx-2 w-full  lg:w-[25%]">
        <h5 class="text-xs  lg:text-lg uppercase text-orange-300">Find US</h5>
        <x-contacts />
    </div>

    <div class="text-white/50 lg:space-x-3 pl-6 py-4 md:!p-0 w-full lg:w-[50%]   justify-center  flex flex-col  lg:flex-row    ">
        @foreach ($menu as $title=> $items)
        <div class="text-white/50 lg:space-x-3 w-full lg:w-[27%] justify-center flex flex-col  lg:flex-row    ">
            <div class="flex flex-col  w-full relative ">
                <h5 class="text-xs mt-5 md:mt-0 text-left lg:text-lg uppercase text-orange-300 ">{{ $title }}</h5>
                <ul class=" m-0 p-0">
                    @foreach ($items as  $item)
                    <li class="py-1"><a class="hover:underline " href="{{ Route::has($item['name']) ?  route($item['name']) : $item['action'] }}">{{$item['label']}} </a> </li>
                    @endforeach
                </ul>
            </div>
         </div>
        @endforeach
    </div>

</div>
