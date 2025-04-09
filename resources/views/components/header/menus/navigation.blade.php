{{-- navigation bar here --}}
@php
$before =' before:absolute before:hidden lg:before:block before:left-0 before:top-[0px] before:w-full
before:h-[125px] before:block before:bg-gradient-to-b before:from-badge1/95 lg:before:h-[300px]';
$seeThrough = in_array(Route::currentRouteName(),['search']);
$seeClass = '';
$textColor = "";
if($seeThrough):
$before  = '';
$seeClass = 'shadow-xl';
$textColor = '!text-badge1 hover:!text-orange-300';
endif;
$home  =  'lg:relative';

if(Route::currentRouteName()  == 'home'):
$home  =  'lg:absolute lg:z-[2] lg:top-[60px]';
endif;

$logoSize  = 'w-[50px] md:w-[100px] md:ml-[20px] ';
    if(Route::currentRouteName()  != 'home'):
    $logoSize  =  'w-[50px] ml-[0px] md:w-[100px] md:ml-[15px]';
    endif;

@endphp

<nav   id="navigation" class="w-full {{$seeClass}} relative {{$home}}       px-0 mx-auto
          h-auto  {{$before}}
      ">
    <div class="flex relative    w-full mx-auto  px-0  lg:py-0  ">
        {{-- site brand here --}}
        <div class="flex xl:ml-20 md:py-4 py-2  px-2 shrink-0 ">
            <a class=" " href="{{ route('home') }}">
                <x-application-logo class=" {{$logoSize }}" />
            </a>

        </div>

        {{-- site navigation menu here --}}
        <div id="menu" v-cloak
            :class="{ 'mobile-menu': !mobile.hidden, invisible: mobile.hidden,'right-[-100%] invisible': mobile.hidden,'right-[0%] visible': mobile.hidden ==false  }"
            class="lg:flex transition-all duration-700 flex-col  lg:flex-row lg:w-full
              mx-auto z-[50]  items-center h-full lg:h-auto lg:shadow-none  lg:top-auto lg:bg-transparent
              fixed top-0 px-2 pt-4 lg:pt-auto lg:visible w-[250px] lg:right-auto lg:relative  bg-zinc-800 shadow-lg ">
            {{-- button to show the menu on mobile --}}
            <div class=" lg:hidden ">
                <x-buttons.default type="basic" @click="showMobile">
                    <span class=" text-white"><i class="fas fa-times fa-lg  "></i></span>
                </x-buttons.default>
            </div>

            <ul
              class="flex flex-col lg:flex-row   lg:items-end lg:justify-end w-full xl:mr-16 lg:ml-10 ">
                @foreach ($menuLinks as $name => $link)
                @php
                $active = Route::currentRouteName() === $link['route'];
                $hasMenu = isset($link['submenu']);

                @endphp
                <li class="lg:inline-block group top-link mx-1 relative after:content[''] after:transition-[width]  after:duration-300
                     after:block  after:bg-orange-300 after:h-[2px]  p-0 {{ $active ? 'after:w-0 lg:after:w-0 ' : 'lg:hover:after:w-full after:w-0' }}

                     flex flex-col w-full lg:w-auto lg:flex-row
                     ">

                    <x-nav-link :has-menu="$hasMenu" action="showSubMenu('{{$name}}')" :active="$active" class="text-sm
                     transition-all  hover:text-orange-300 {{$textColor}} uppercase py-2 border-zinc-500 m-0 px-2 w-full lg:py-3
                       lg:w-auto border-b lg:border-b-0 border-dotted last:border-b-0 hover:pl-6 lg:hover:pl-2
                      " href="{{ route($link['route']) }}">
                        {!! $name !!}
                    </x-nav-link>


                    @if ($hasMenu )

                    @php
                    $width = ($link['menus'] === 1) ? 'lg:w-[190px] w-[250px]' : 'lg:w-[800px] w-[250px]
                    lg:left-[-250px]';
                    @endphp
                    {{-- manage the dropdown menus on mobile devices --}}
                    <div v-cloak :class="{'invisible  right-[-100%]':mobile.dropdowns['{{$name}}'].hidden, 'visible right-[0%]':mobile.dropdowns['{{$name}}'].hidden == false}"
                        class=" lg:absolute fixed lg:top-[50px] lg:pt-3 px-3 lg:opacity-0 right-0 lg:translate-y-[+2em] lg:invisible z-[-1]
                        {{$width}} lg:bg-badge1/75 transition-all duration-700
                        lg:group-hover:visible lg:group-hover:z-[1] lg:group-hover:translate-y-[0%] lg:group-hover:opacity-[1]
                        lg:flex lg:rounded-sm flex-col  lg:shadow-xl overflow-y-auto
                            h-screen lg:h-auto  lg:right-auto top-0 p-2 lg:p-0  z-[51]  bg-zinc-800
                         ">
                        <div class=" lg:hidden flex justify-between items-center">
                            <span class="font-bold block text-white uppercase ">{!! $name !!}</span>
                            <x-buttons.default type="basic" @click="showSubMenu('{{$name}}')" class=" block ">
                                <span class="text-white"> <i class="fas fa-angle-left fa-x2    "></i></span>
                            </x-buttons.default>
                        </div>

                        {{-- display the sub-menu that has only one menu --}}
                        @if ($link['menus'] === 1)
                        @foreach ($link['submenu'] as $sk => $sb)
                        <x-header.menus.dropdown.link :route="$sb['route']" :text="$sk"
                            class="   border-b border-dotted  border-b-gray-400">
                            {{ $sk }}
                        </x-header.menus.dropdown.link>
                        @endforeach

                        @else
                        {{-- display the sub-menu that has more than one menu --}}
                        <div v-cloak class="flex flex-col ">
                            <div class="flex p-3 flex-col lg:flex-row">

                                @foreach ($link['submenu'] as $sk2 => $sb2)
                                <div class="flex flex-col lg:w-1/3 w-full mx-auto lg:mx-4">
                                    <h4
                                        class="prose md:mx-3 text-lg text-white lg:text-white font-bold border-b border-b-slate-600 my-2 capitalize py-2">
                                        {{$sk2}}</h4>
                                    <div class="flex flex-col">
                                        @foreach ($sb2 as $sb2k=> $sb2i)
                                        <x-header.menus.dropdown.link py="py-1"
                                            :path="$sk2 == 'Departments'?'academics/departments/': ($sk2 == 'student Clubs'?'school-life/clubs/':null)"
                                            :route="$sb2i['route']?? Str::slug($sb2i['name']) " class="py-2">
                                            @if ( in_array($sk2,['Departments','student Clubs']))
                                            {{ ucwords($sb2i['name']) }}
                                            @else
                                            {{ ucwords($sb2k) }}
                                            @endif

                                        </x-header.menus.dropdown.link>
                                        @endforeach
                                    </div>

                                </div>
                                @endforeach

                            </div>

                        </div>
                        @endif

                    </div>
                    @endif


                </li>
                @endforeach
            </ul>



        </div>


        <div class="flex   w-auto mr-0 mx-auto justify-end  ">
            <!-- Mobile menu button

                -->
            <div class="lg:hidden menu-toggle md:flex hidden place-self-center  mx-0 mr-5 md:mr-20 items-center justify-end">
                <button @click="showMobile" class="outline-none bg-badge1 p-1 mobile-menu-button">
                    <svg class=" w-7 h-7 hover:text-orange-300 text-white " x-show="" fill="none" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                        <path d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
            <button @click="closeSearch"
                class="search-icon md:flex  hidden  justify-center text-badge1 rounded-l-full order-1 mx-0 focus:outline-none active:outline-none items-center transition-all duration-500 text-center sm:bg-green-600 hover:text-white hover:bg-red-600  w-16 md:w-16 py-1 mr-0   uppercase  text-lg font-extrabold  sm:text-white  ">
                <i class="fas fa-search fa-xl  "></i>
            </button>

        </div>

    </div>

</nav>
