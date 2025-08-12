@props(['event', 'index'])

<div class="flex justify-between p-10 rounded-lg w-full {{ $index % 2 == 0 ? ' bg-white ' : '' }}  flex-col lg:flex-row">
    <div class="w-full lg:w-[20%] h-[100px] ">
        <div class="w-[90%] text-center py-10 rounded-lg bg-giit text-white">
            <h2 class="heading text-4xl text-white">{{ $event->start->format('d') }}</h2>
            <h3 class="heading text-white text-xl">{{ $event->start->format('M Y') }}</h3>
        </div>
    </div>
    <div style="background-image: url({{ $event->image }})"
     class="w-full lg:w-[30%] border-[15px] outline outline-1  outline-giit border-white rounded-lg h-[250px] bg-cover bg-no-repeat  ">

    </div>
    <div class="w-full lg:w-[50%] px-8 ">
        <h2 class=" text-3xl  px-0 py-5 ">{{ $event->title }}</h2>
        <p>{{ $event->summary }}</p>
        <div class="text-2xl my-4">
            <strong>location:</strong> <span class="text-gray-600">{{ $event->location }}</span>
        </div>
    </div>

</div>
