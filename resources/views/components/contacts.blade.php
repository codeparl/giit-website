@props(['showIcons'=>true, 'asList'=>true])
<div class="flex flex-col space-y-0 w-full mx-auto">

    @foreach (__('school.contacts') as $icon => $contact)
    <div class="w-full   py-1  block  text-white/75">
        @if ($asList)
        <span class="flex justify-start  items-start mt-0 ">
            @if ($showIcons)
            <span class="flex relative justify-center items-center w-9 text-center h-9 px-5  bg-gray-600 leading-[10px]  rounded-full "><i
                    class="fas fa-{{$icon}}  "></i></span>
            @endif

            <span class="inline-block ml-2 text-white/75">{!! $contact !!}</span>
        </span>

        @else
        <span class="text-white/50">{!! $icon != 'clock' ? $contact : '' !!} </span><br>
        @endif

    </div>
    @endforeach
</div>
