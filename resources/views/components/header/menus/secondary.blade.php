@props(['icon', 'text', 'href'])

<div  class=" ml-0 w-full mr-5  border-b border-b-gray-700  py-3 flex justify-start
  md:w-auto md:border-0 md:justify-end">
    
  @php
  if($text == 'Login' && Auth::check()):
    $text = 'Logout';
    $href  =  url('logout');
    $icon = 'door-open';
    endif;
  @endphp


@if (Auth::check()  && $text =="Logout" )
<a onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
  class="block transition-all group duration-500 capitalize hover:text-red-500 leading-5   mr-0 text-xs text-white" href="{{$href ?? '#'}}"><i class="fas fa-{{$icon}} fa-sm   group-hover:text-red-500  text-orange-300 mr-2 "></i>
    {{$text}}</a>
    <form id="logout-form" action="{{route('logout')}}" method="POST" class="hidden">
        @csrf
    </form>
@else
<a class="block transition-all group duration-500 capitalize hover:text-red-500 leading-5   mr-0 text-xs text-white" href="{{$href ?? '#'}}"><i class="fas fa-{{$icon}} fa-sm   group-hover:text-red-500  text-orange-300 mr-2 "></i>
    {{$text}}
</a>   
@endif
  
</div>

