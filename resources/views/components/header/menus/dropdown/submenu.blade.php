@props(['items'])
@php
    $wide  = $items['sub']['wide'] ? 'w-[100%] left-0 top-0  top-[17.5%]' : 'w-[300px]';
@endphp
<div x-cloak  x-show="open" @click="open = true" @click.outside="open = false" class="sub-menu {{ $wide }}  absolute block  bg-white p-5">

    <ul class="{{ $items['sub']['wide'] ? 'flex justify-center space-x-4 flex-wrap' : '' }} ">
        @foreach ($items['sub']['menu'] as $sub)
        <li >
            @if (isset($sub['menu']))
                <x-header.menus.dropdown.inner-menu :index=" $loop->last ? -1 :  $loop->index  " :menu="$sub" />
                @else
                <a href="{{ route($sub['name']) }}">{{ $sub['label'] }}</a>

            @endif
        </li>
        @endforeach
    </ul>
</div>
