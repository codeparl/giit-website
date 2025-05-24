@props(['url'=>'#', 'text'=>''])
<div {{$attributes->merge(['class'=>'inline-flex w-full mx-auto justify-start '])}}>
    <a class="w-full block border border-transparent hover:text-orange-300 title relative hover:border-orange-300 transition-all duration-500 py-3 px-2 text-2xl
     after:absolute  after:right-[5px] group after:w-0 after:h-0 after:border-b-[17px]
      after:border-l-[17px] after:border-white after:bottom-[6px] hover:after:border-b-orange-300 after:border-l-transparent after:transition-all
    " href="{{$url}}">{{$text}}</a>
</div>
