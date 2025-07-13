@props(['items'])
@php
    $wide  = $items['sub']['wide'] ? '!w-[100vw] left-0   top-0 lg:top-[150px]  xl:top-[137px]' : 'w-[300px]';
@endphp
<div x-cloak  x-show="open" @click="open = true" @click.outside="open = false" class="sub-menu {{ $wide }} z-10 relative translate-x-0 lg:absolute block  bg-white lg:p-3">

    <ul class="{{ $items['sub']['wide'] ? 'flex flex-col lg:flex-row justify-center lg:space-x-4 flex-wrap' : '' }} ">
        @foreach ($items['sub']['menu'] as $sub)
        <li >
            @if (isset($sub['menu']))
                <x-header.menus.dropdown.inner-menu :index=" $loop->last ? -1 :  $loop->index  " :menu="$sub" />
                @else
                <a class="text-giit-800 hover:underline" href="{{ isset($sub['url']) ? url($sub['url']) :  route($sub['name']) }}">{{ $sub['label'] }}</a>

            @endif
        </li>
        @endforeach
    </ul>
</div>
