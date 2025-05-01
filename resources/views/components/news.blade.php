@props(['title'=>'','date'=>'','text'=>'','image'=>'','url'=>''])

<div
{{$attributes->merge(['class'=>'m-[0px_0_40px] mx-2 w-[300px] rounded-lg wow fadeInUp p-0 flex flex-col hover-zoom bg-white ]'])}}>
    <div style="background-image: url({{asset('images/'.$image)}})"
        class="image w-full rounded-t-lg mx-auto pb-[75%] bg-cover bg-no-repeat bg-center "></div>
    <div class="p-3">
    <h5 class="heading ">{{$title}}</h5>
    <div class="news-body ">
        {!! truncate($text,210,'javascript:','text-blue-500 read-more whitespace-nowrap') !!}
    </div>
    <div class="news-read-more"><a href="{{$url}}">{{__('read more')}} <i class="fas fa-angle-right fa-sm  "></i> </a>
    </div> <h6 class="news-date">{{$date}}</h6>
    </div>



</div>
