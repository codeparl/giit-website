@props(['placeholder'=>"Search Kyaddondo Secondary school","submit"=>"Search"])
<div id="search" :class="{open:search.open}" class="cp-search-overlay   ">
    <button type="button" @click="closeSearch" class="bg-red-600 close right-[15px] "> <i class="fas fa-times fa-sm  "></i> </button>
    <form id="contact" action="{{route('search')}}" method="get">
        <fieldset>
            <input type="search" class="ring-0 focus:ring-0 text-sm md:text-base lg:text-5xl" name="q" placeholder="{{$placeholder}}" aria-label="Search through site content">
        </fieldset>
        <fieldset>
            <button type="submit" class="bg-green-600 " > <i class="fas fa-search fa-sm  "></i> {{$submit}}</button>
        </fieldset>
    </form>
</div>
