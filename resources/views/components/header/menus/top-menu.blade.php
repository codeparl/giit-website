@props(['top'])
<ul class="flex lg:flex-row order-2 bg-giit  py-0 lg:bg-inherit lg:order-1 flex-col  w-full justify-start  lg:justify-center   xl:justify-start lg:space-x-2  overflow-hidden">
    @foreach ($top as $items)
        <li class="relative group  p-0 lg:px-2">
            <div class="    ">
                <a class="transition-all  p-2 py-2 lg:p-0 border-b border-dotted lg:border-0 duration-300 hover:text-giit-orange uppercase text-sm text-white block lg:py-1 font-notolight " href="{{ route($items['name']) }}">{{ $items['label'] }}</a>
            </div>

        </li>
    @endforeach
</ul>
