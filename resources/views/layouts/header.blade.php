<header id="site_header" x-data="{ open: false, search: false, toggleMenu: false, q:@js(request()->q ?? '') }"
    class="
     bg-white  fixed items-center lg:items-stretch py-2 lg:py-0 lg:min-h-[137px] shadow-xl border-b border-gray-100 flex   z-[4] justify-between flex-wrap w-full">
    <div id="brand"
        class=" w-full md:w-[80%] space-y-4  relative lg:w-full flex justify-start sm:justify-center flex-col items-start sm:items-center xl:w-[25%] xxl:w-[35%]  ">

        <div class=" relative   lg:block top-0 lg:left-2 w-full text-center text-xs py-2 xxl:text-base text-giit ">
            <span class="inline-block px-2"> <i class="fas fa-phone  px-1  "></i>+256 702 945 602</span> |
            <span class="inline-block px-2"> <i class="fas fa-globe px-1   "></i>+256 702 772 516 354</span>
        </div>
        <x-application-logo />

    </div>
    <div id="" class=" absolute right-4 top-[60px]  lg:hidden w-[10%] text-center">
        <button @click="toggleMenu = true " class="text-2xl"> <i class="fas fa-bars    "></i> </button>
    </div>

    <div id="menu" x-cloak :class="toggleMenu ? 'visible  ' : 'invisible translate-x-[100%] lg:translate-x-[0%]'"
        class="fixed h-full overflow-y-auto  top-0 right-0 lg:static bg-white transition-all duration-300 ease-out w-full lg:w-full  xl:w-[65%] xxl:w-[55%]  translate-x-0  lg:visible
    border-l lg:border-0 border-l-gray-200 shadow-lg lg:shadow-none   items-end lg:flex flex-col  justify-start lg:items-start  p-0">

        <div id="top"
            class="  flex flex-col  lg:flex-row lg:h-[40px] justify-center xl:justify-between items-center xl:rounded-bl-lg lg:bg-giit-800 w-full mr-0  ">
            <x-header.menus.top-menu :top="$menu['top']" />

            <div
                class="buttons text-giit lg:text-white w-full  relative order-1 !px-5 py-3 flex justify-end lg:justify-center  lg:pr-0 lg:w-[25%]  items-center">
                <button @click="toggleMenu = false " class="absolute  left-2 top-2 text-2xl lg:hidden"> <i
                        class="fas fa-times    "></i> </button>

                        <button @click="search = true " class="icon !mr-5 button"> <i class="fas fa-search    "></i> </button>



                <x-header.search placeholder="Search courses..." />

                @auth
                    <button @click="open = ! open" class="button relative text-sm basic p-1 border-0">Logout <i
                            class="fas fa-angle-down "></i>
                        <div id="logout" x-cloak x-show="open" @click="open = false" @click.outside="open = false"
                            class="min-h-[100px] text-giit lg:text-white  w-[200px] p-0 bg-white absolute shadow-xl right-0 rounded-lg top-[35px] z-[10]">
                            <span class=" absolute -top-5 right-3">
                                <i class="fas fa-caret-up fa-3x text-white  "></i></span>
                            <x-header.loggedin />
                        </div>
                    </button>
                @else
                    <a class=" underline uppercase" href="{{ route('login') }}">Login</a>

                @endauth
            </div>
        </div>
        <div id="primary"
            class=" w-full   order-2 flex flex-col lg:flex-row  py-2 xl:py-0 justify-between  items-center ">
            <x-header.menus.primary-menu :primary="$menu['primary']" />
            <div
                class="buttons flex justify-center mt-5 lg:mt-0 items-center flex-col lg:flex-row lg:mr-10 w-full lg:w-[10%]  order-2">
                <a class="button transition-all py-2 xl:py-3 duration-300 ease-in-out hover:text-white hover:bg-giit bg-giit-orange font-extrabold border-transparent"
                    href="{{ route('application') }}">Apply</a>

            </div>
        </div>

    </div>

</header>
<div class="relative mb-[50px]  lg:mb-[136px]  h-1 p-0 m-0 "></div>
