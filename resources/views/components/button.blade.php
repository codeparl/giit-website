@props(['url'=>'#','text'=>'Learn More','icon'=>'','classes'=>""])
<p {{ $attributes->merge(['class'=>'clip-pathed w-full text-left']) }}>
    <a href="{{$url}}" class="{{$classes}} hover:bg-orange-300 hover:scale-[1.05]  hover:border-orange-300">{{$text}}
        @if (!empty($icon))
        <i class="fas fa-angle-{{$icon}} fa-sm  "></i>
        @endif
    </a>
</p>
