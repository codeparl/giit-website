@props(['place'=>'header'])
@switch($place)
    @case('header')
    <a href="{{ route('home') }}" class="flex items-center">
        <img width="350" class="w-[250px] lg:w-[350px] xl:w-[250px] xxl:w-[400px]" src="{{ asset('images/giit-logo.jpg') }}" alt="Giit Logo" >
    </a>
        @break
    @case('footer')
    <a href="{{ route('home') }}" class="flex items-center">
        <img width="150" class="w-[70px]" src="{{ asset('images/giit-logo.gif') }}" alt="Giit Logo" >
    </a>
        @break
@endswitch

