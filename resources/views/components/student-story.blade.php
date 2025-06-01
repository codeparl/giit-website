@props(['story'])
@php
    if (!$story['image'])
        $story['image'] = 'phd/photo.jpg';
@endphp
 <section class="flex w-full  flex-wrap lg:space-x-1 bg-white relative my-[50px] justify-center border ">

    <div class="w-full lg:w-[45%] box-border relative lg:p-[50px]">
        <div class="w-full border-8 border-giit ">
            <img width="600" class="w-full  p-4 block rounded-sm"
                src="{{asset('images/'.$story['image'])}}" alt="{{$story['author']}} at {{ config('app.name') }}">
        </div>
        <div class="my-5">
            <h4 class="title text-badge1 uppercase text-2xl">{{$story['author']}} </h4>
            <span class="text-xl block uppercase  text-gray-600"> {{$story['title']}}</span>
        </div>
    </div>

    <div class="w-full box-border lg:w-[45%] relative mt-[40px] lg:p-5">
        <article class="lg:w-[95%] w-full text-lg shadow-lg  prose p-4 lg:p-10  leading-[2]   ">
            <span class="mr-2"><i class="fas fa-quote-left fa-4x text-gray-300 "></i></span>
            {{$story['text']}}
        </article>
    </div>

 </section>



