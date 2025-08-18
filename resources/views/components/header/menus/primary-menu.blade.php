@props(['primary'])
<ul
    class="flex flex-col lg:flex-row  lg:justify-center w-full items-start xl:justify-start lg:items-center lg:space-x-6 ">
    @foreach ($primary as $items)
        <li class=" group w-full lg:w-auto   lg:mx-1" x-data="{ open: false }">
            <div
                class=" transition-all duration-300 ease-in-out  border-b-transparent border-b-4 group-hover:border-giit  ">
                <a @if (isset($items['sub'])) @click.prevent="open = ! open" @endif
                    class=" block relative uppercase p-2 lg:p-0 border-b border-dotted border-giit-800 lg:border-0 lg:py-[10px] xl:py-[32px] font-notomedium  xxl:text-sm "
                    href="{{ url($items['route']) }}">{{ $items['label'] }}
                    @isset($items['sub'])
                        <span class="inline-block pl-1"> <i class="fas fa-angle-down    "></i> </span>
                    @endisset

                </a>

                @isset($items['sub'])
                    <x-header.menus.dropdown.submenu :items="$items" />
                @endisset
            </div>

        </li>
    @endforeach
</ul>
