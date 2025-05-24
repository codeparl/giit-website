<x-admin-layout>


        @php

        $prix = 'dashboard.';
        $page = $action != null ? $prix  . '.' . $post . '.' . $action : $prix  . '.' . $post . '.' . $post;
        if ($post == null && $dashboard) {
            $page = $prix . $dashboard . '.' . $dashboard;
        }
        if ($post == null) {
            $page = 'dashboard';
        }

    @endphp
    <script>

    </script>_
    <div  x-data="{notification:{show:false},showAuthMenu:false}"

    style="background-image: url({{ asset('images/bg/kampala-2376014_1280.jpg') }})" id="admin-portal"
        class="pb-[30px] h-full !bg-none relative bg-no-repeat bg-cover bg-gray-100  min-h-full max-h-full ">
        <div id="appheader" class="relative w-full">
            <x-admin.messages />
            <div class="dimmer hidden fixed    md:hidden bg-black/50 z-[10] top-0 left-0 right-0 bottom-0"></div>
            <x-notification title="Welcome come  back" />

            <!--navigation bar or admin bar -->
            <header
                class="min-h-[50px]  mx-auto shadow-sm border-b pt-[10px] bg-white mb-[20px]  w-full  transition-all duration-500 ease-in-out admin-bar  md:min-w-[300px] !pl-0  md:!pl-[40px] z-10 fixed top-0 left-0 right-0 ">

                <div class="w-full md:w-[99.5%] h-auto lg:px-4  relative flex justify-between items-center">

                    <nav
                        class="  left-0 top-0 w-auto  after:clear-both after:block  transition-all duration-500 ease-in-out">
                        <div class="flex flex-start items-center w-full">
                            <label
                                class="sidebar-humbuger big  invisible  float-none  lg:float-left px-2   mr-0   dz-swap ">

                                <!-- this hidden checkbox controls the state -->
                                <input class="hidden" autocomplete="off" type="checkbox" />
                                <!-- close icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-6    dz-swap-on  h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
                                </svg>
                                <!--  icon menu -->
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-6  dz-swap-off  h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6.75 15.75L3 12m0 0l3.75-3.75M3 12h18" />
                                </svg>
                            </label>

                            <label
                                class=" sidebar-humbuger whitespace-nowrap md:invisible   md:float-none float-left px-2   mr-0   dz-swap ">
                                <!-- this hidden checkbox controls the state -->
                                <input class="hidden" autocomplete="off" type="checkbox" />
                                <!--  icon  menu -->
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-6  dz-swap-on   h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6.75 15.75L3 12m0 0l3.75-3.75M3 12h18" />
                                </svg>
                                <!-- close icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-6 dz-swap-off  h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
                                </svg>

                            </label>
                            <ul class="hidden md:block">
                                {!! adminBreadcrumb(
                                    'float-left capitalize mx-[5px] text-[#1e70bf]',
                                    'active capitalize  float-left',
                                    '<i class="fas  fa-angle-right fa-xs  "></i>',
                                ) !!}
                            </ul>
                        </div>
                    </nav>
                    <div class="  right-[20px]  pr-5 top-[5px]    w-auto">
                        <div class="relative flex justify-between items-center">

                            <ul class=" flex justify-end items-center">
                                <li class=" block">
                                    <x-message.admin-bar />
                                </li>
                                <li class="block">
                                    <button id="showNotificationBtn"   title="Open notifications"
                                        class=" relative mr-6   !bg-white circular ui icon button hover:!bg-gray-300/5">
                                        <span class="sr-only">Open notifications</span>
                                        <svg class=" w-7 h-7" xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                            </path>
                                        </svg>
                                        <span
                                            class="w-[10px] hidden h-[10px] bg-blue-600  rounded-full  text-sm  absolute top-[10px] right-[5px] "></span>
                                    </button>
                                </li>
                                <li x-cloak class=" relative block">
                                    <x-buttons.user />
                                </li>

                            </ul>
                        </div>
                    </div>

                </div>
                <div class="absolute hidden silent-preloader  bottom-[10px]  left-[60%] ">
                    <span class="flex font-bold items-center"><i class="fas fa-spinner mt-1 mr-1  fa-spin  "></i> <span
                            class="text"></span></span>
                </div>
            </header>

        </div>
        <!--side bar-->
        <aside id="sidebar" style="overflow-anchor: none; touch-action: auto; "
            class="h-full  overflow-hidden   sidebar border-r flex flex-col top-0 left-0 transition-all duration-500 ease-in-out  fixed  ml-[-100px] md:ml-0  w-[100px]     z-20 bg-giit-800">

            <div class="w-full p-0 relative h-auto ">
                <a href="{{ url('admin') }}"
                    class=" p-3 bg-white text-[#1e70bf] align-middle leading-[70px] h-[70px]  overflow-hidden uppercase before:table float-left w-full after:clear-both  relative">
                    <div class="w-[60px] logo h-[60px]  inline-block ">
                        <x-admin-logo />
                    </div>

                </a>

            </div>
            <div class="nano">
                <div class="nano-content">
                    <!-- admin menu -->
                    <div class="p-0 pb-5 overflow-y-auto  w-full">@include('dashboard.admin-menu', ['dashboard' => $post])</div>
                </div>
            </div>
        </aside>
        <!--main content -->

        <div class="p-0  mx-auto   w-full main-content  relative">
            <div
                class="body-content overflow-hidden    relative pb-[100px]   after:table  before:table !ml-0  md:!ml-[90px] transition-all duration-500  ease-in-out pt-[50px]  ">
                <x-preloader class="hidden" />
                @includeWhen(view()->exists($page), $page, $data)
                @if (request()->url() == url('/admin'))
                    @include('dashboard.dasheboard', $data)
                @else
                    @if (request()->url() == url('/me'))
                        @include('dashboard.profile', $data)
                    @else
                        @includeUnless(view()->exists($page), 'dashboard.template-not-found')
                    @endif
                @endif
            </div>
        </div>


    </div>
    <footer
        class="admin-footer h-[50px]   bg-white/70 pt-0 pb-5  px-0 block bottom-0 left-0 md:left-[55px] right-0  w-full transition-all duration-500 ease-in-out ">
        <div class="w-full    bg-white ">
           <x-footer-copyright > </x-footer-copyright>

        </div>
    </footer>

</x-admin-layout>
