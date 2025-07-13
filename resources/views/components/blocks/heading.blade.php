@props(['data'])
@php
    $level = $data['level'];
@endphp

@switch($level)
    @case(1)
        <h1 class="heading ">{{ $data['text'] }}</h1>
        @break
    @case(2)
        <h2 class="heading text-2xl ">{{ $data['text'] }}</h2>
    @break
    @default

@endswitch
