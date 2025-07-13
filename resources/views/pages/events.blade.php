<x-page page="events">
    <section class="w-full bg-[#F4F1DE] my-10 p-4">
        <div class="container lg:w-[75%] mx-auto ">
            <div class="">
                <h2 class="heading text-4xl p-4">Upcoming Events</h2>
            </div>

            <div class="flex flex-col space-y-20 ">
            @foreach ($events as $event)
             <x-event :event="$event" :index="$loop->index" />
            @endforeach
            </div>
        </div>
          <div class="w-full mx-auto my-4 lg:w-[75%]">
        {{ $events->links('pagination::tailwind') }}
    </div>
    </section>
    <!-- add events pagination -->


</x-page>
