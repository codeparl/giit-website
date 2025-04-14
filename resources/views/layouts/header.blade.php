<header id="site_header" class=" bg-white items-stretch h-[137px] shadow-lg border-b border-gray-100 flex py-0  justify-between w-full">
<div id="brand" class="w-full flex justify-center flex-col items-center lg:w-[25%] xxl:w-[35%]  ">
    <x-application-logo />

</div>
<div id="menu" class="w-full lg:w-[75%] xxl:w-[65%] flex flex-col justify-start items-start  p-0">
    <div id="top" class="relative flex py-4 justify-between items-center rounded-bl-lg bg-giit-800 w-full mr-0  overflow-hidden">
        <x-header.menus.top-menu :top="$menu['top']" />
        <div class="buttons pr-10" >
        <button class="icon text-white button" > <i class="fas fa-search    "></i> </button>
         </div>
    </div>
    <div id="primary" class=" w-full flex justify-between  items-center ">
        <x-header.menus.primary-menu :primary="$menu['primary']" />
        <div class="buttons mr-10" >
            <a class="button transition-all duration-300 ease-in-out hover:text-white hover:bg-giit bg-giit-orange font-extrabold border-transparent" href="#">Apply</a>
         </div>
    </div>
</div>

</header>

