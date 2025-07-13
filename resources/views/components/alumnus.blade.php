@props(['alumnus','button'=>true])
<div {{ $attributes->merge(['class' => 'flex relative w-full flex-col p-4  shadow-md border rounded-md']) }}>

    <div class="w-full items-start   flex flex-col lg:flex-row justify-between">
        <div class="w-full lg:w-[63%]  py-4">
            <h2 class="heading px-0 text-2xl">{{ $alumnus->name }}</h2>
            <h2 class="text-xl text-gray-600">Graduated in {{ $alumnus->year->format('Y') }}</h2>
            <p class="prose my-5 ">{{ $alumnus->bio }}</p>
            @if ($alumnus->story && $button )
                <a href="{{ route('menu.top.alumni', ['id' => Str::slug($alumnus->name)]).'?id='.$alumnus->id }}" class="button rounded-none">Read my
                    story</a>
            @endif
        </div>

        <div class="image  w-full    lg:w-[35%]  mx-auto  ">
            <img width="300" class="ui image p-3 bg-giit  mx-auto block max-w-full" src="{{ $alumnus->image }}" alt=""
                srcset="">
        </div>
    </div>

    <div class="prose max-w-full">{{ $slot }}</div>

</div>
