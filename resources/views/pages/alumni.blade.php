<x-page page="alumni">


   <section class="w-full  my-10 p-4">
        <div class="container lg:w-[75%] mx-auto ">
            <div class="flex flex-col space-y-20 ">
            @foreach ($alumni as $alumnus)
             <x-alumnus :alumnus="$alumnus" />
            @endforeach
            </div>
        </div>
          <div class="w-full mx-auto my-4 lg:w-[75%]">
        {{ $alumni->links('pagination::tailwind') }}
    </div>
    </section>

</x-page>
