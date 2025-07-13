@props(['title'=>'','date'=>'','text'=>'','image'=>'','url'=>''])

<div
{{$attributes->merge(['class'=>'m-[0px_0_40px] mx-2 w-[300px]  rounded-lg wow fadeInUp p-0 flex flex-col hover-zoom bg-white ]'])}}>
    <div style="background-image: url({{$image}})"
        class="image w-full rounded-t-lg mx-auto pb-[75%] bg-cover bg-no-repeat bg-center "></div>
    <div class="p-4">
    <h6 class="news-date px-0">{{$date}}</h6>
    <h5 class="heading px-0">{{$title}}</h5>
    <div class="news-body ">
        {!! truncate($text,210,'javascript:','text-blue-500 read-more whitespace-nowrap') !!}
    </div>
    <div class="news-read-more my-3 uppercase"><a href="{{$url}}">{{__('read more')}} <i class="fas fa-angle-right fa-sm  "></i> </a>
    </div>
    </div>



</div>
