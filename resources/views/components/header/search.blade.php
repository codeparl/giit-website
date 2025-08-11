@props(['placeholder'=>"Search...","submit"=>"Search"])
<div id="search" :class="search ? 'open' : ''"
class="cp-search-overlay !ml-0 h-[25%] flex flex-wrap  w-full p-0  justify-between ">
    <button type="button" @click.prevent="search=false" class="bg-red-600 close right-[15px] "> <i class="fas fa-times fa-sm  "></i> </button>
    <form id="search-form" action="{{ route('search') }}" method="get">
        <fieldset>
            <input type="search" class="ring-0 focus:ring-0 w-[75%] text-sm md:text-base lg:text-5xl" name="q" placeholder="{{$placeholder}}" autocomplete="off" aria-label="Search through site content">
        </fieldset>
        <fieldset>
            <button type="submit" class="bg-green-600 " > <i class="fas fa-search fa-sm  "></i> {{$submit}}</button>
        </fieldset>
    </form>
</div>
