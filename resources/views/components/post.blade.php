@props(['post'])

<div
{{$attributes->merge(['class'=>'md:m-[0px_0_40px] mx-auto md:mx-4 w-[300px] md:w-[410px]  rounded-lg wow fadeInUp p-0 flex flex-col  bg-white ]'])}}>
    <div style="background-image: url({{$post->image}})"
        class="image w-full  mx-auto pb-[50%] bg-cover bg-no-repeat bg-center "></div>
    <div class="p-4 px-0">
    <h5 class="heading px-0">{{$post->title}}</h5>
    <div class="news-body my-4 prose ">
        {{ $post->excerpt }}
    </div>
    <div class="news-read-more !my-7 uppercase">
        <a class="button ui transition-all duration-300 ease-linear border-giit rounded-none bg-giit text-white hover:text-giit hover:bg-white "
         href="{{url('posts/'.$post->slug).'?id='.$post->id}}">{{__('Read More')}}

        </a>
    </div>
    </div>



</div>
