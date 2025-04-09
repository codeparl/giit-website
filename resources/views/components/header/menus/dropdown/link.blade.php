@props(['route'=>"home",'py'=>'py-2', 'path'=>null])
@php
if(Route::has($route))
$link = route($route);
else
$link  = $path != null ? url($path.$route) : $route ;
@endphp
<a href="{{$link}}" {{$attributes->merge(['class'=>"no-underline block
    lg:text-white text-white ".$py." bg-zinc-800 lg:bg-transparent transition-all ease-in-out
    duration-300
    hover:text-orange-300 text-sm hover:pl-6 lg:px-2 last:border-0 "])}} > {{$slot}}</a>
