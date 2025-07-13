
<x-page page="stories">
@php
   $stories =  App\Models\Story::paginate(10)
@endphp
   <div class="w-full bg-gray-100 pt-2 mt-3 ">
        <div class="xl:w-[80%]   bg-gray-100 my-7  justify-center px-3 lg:p-0    mx-auto ">
            @foreach ( $stories as  $story)
            <x-student-story :story="$story"/>
            @endforeach
        </div>
              <div class="w-full mx-auto my-4 lg:w-[75%]">
        {{ $stories->links('pagination::tailwind') }}
    </div>

    </div>

</x-page>
