
<x-page page="stories">
     @php
        $data = loadJson('pages/stories');
    @endphp
   <div class="w-full bg-gray-100">
        <div class="xl:w-[80%]   bg-gray-100  justify-center px-3 lg:p-0    mx-auto ">
            @foreach ( $data['stories'] as  $story)
            <x-student-story :story="$story"/>
            @endforeach
        </div>

    </div>

</x-page>
