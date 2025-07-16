<ul class="flex flex-wrap gallery-nav items-center bg-gray-200 ml-[15px] mb-0 p-3">

    <li class=" mr-[55px]" data-filter="all">

        <a href="javascript:void(0);" class="p-[15px] text-badge1 lg:bg-badge1 lg:text-white  " >

            <i class="fas fa-layer-group tm-gallery-link-icon"></i>

            All

        </a>

    </li>



    @foreach (__('school.categories.gallery') as $cat)

    <li data-filter="{{$cat}}" class="mr-[55px] ">

        <a data-id="{{$cat}}" href="javascript:void(0);" class="p-[15px] " data-filter="{{$cat}}">

            <i class="fas fa-layer-group tm-gallery-link-icon"></i>

           {{Str::title($cat)}}

        </a>

    </li>

    @endforeach

    <li data-shuffle class=" mr-[55px]"> <a href="javascript:void(0);" class="p-[15px] " >

        <i class="fas fa-random "></i>

        Shuffle

    </a>  </li>

</ul>

