@props(['type'])
@php

    $class =  'text-gray-900  border-0  focus:outline-none  font-medium rounded-lg text-sm px-5 py-2.5 mr-2 mb-2    bg-transparent ';
    switch($type){
        case 'round':
        $class = $class.' rounded-full ';
        break;
    }
@endphp

<button  type="button" {{$attributes->merge(['class'=>$class])}} >
    {{$slot}}
</button>
