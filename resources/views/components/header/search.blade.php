@props(['placeholder'=>"Search...","submit"=>"Search"])
<div id="search"
     :class="{ 'open': search }"
     x-cloak
     class="cp-search-overlay  bg-giit mx-0 space-x-0 md:bg-giit/95 fixed inset-0 z-50 flex flex-col md:flex-row md:items-start md:justify-center  md:p-6 ">

    <button
                id="closeSearch"
                @click.prevent="search = false"
                class="absolute right-6 top-6 text-white hover:text-gray-200 transition-colors"
                aria-label="Close search"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

    <!-- Search Form -->
    <form id="search-form"
          action="{{ route('search') }}"
          method="get"
          class=" w-full lg:w-[85%] bg-giit/75 md:bg-white/95 mt-[50px] lg:mt-0 flex flex-col md:flex-row items-center gap-2 px-6  py-3 rounded-lg shadow-lg">

        <input type="search"
               name="q"
               x-model="q"
               class="flex-1 md:bg-transparent w-full md:w-auto rounded-lg md:rounded-none border-0 focus:ring-0 bg-white/75  placeholder-gray-500 text-gray-700 text-lg md:text-2xl"
               placeholder="{{ $placeholder }}"
               autocomplete="on"
               aria-label="Search through site content">

        <button type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded transition">
            <i class="fas fa-search fa-sm"></i> {{ $submit }}
        </button>
    </form>
</div>



