@php
    $featuredEvents = \App\Models\EventItem::where('start', '>=', today())
        ->orderBy('start', 'asc')
        ->take(3)
        ->get();
@endphp

<div class="w-full bg-gray-800 mx-auto px-4 py-8">
    <section class="mb-12 w-full mx-auto lg:w-[65%]">
        <!-- Section Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
            <h2 class="text-2xl heading font-bold text-white">Upcoming   Events</h2>

        </div>

        <!-- Events List -->
        @if($featuredEvents->isEmpty())
            <div class="text-center py-6">
                <p class="text-gray-500">No upcoming events at the moment.</p>
            </div>
        @else
            <div class="space-y-6">
                @foreach($featuredEvents as $event)
                    <article class="flex items-start p-4 bg-gray-900 rounded-xl shadow-sm   hover:shadow-md transition-shadow duration-200">
                        <!-- Small Round Image -->
                        <div class="flex-shrink-0 mr-4">
                            <img
                                src="{{ $event->image ?? 'https://via.placeholder.com/60x60/indigo/white?text=Event' }}"
                                alt="{{ $event->title }}"
                                class="w-16 h-16 rounded-full object-cover border-2 border-gray-200"
                            >
                        </div>

                        <!-- Date Badge -->
                        <div class="flex-shrink-0 text-center mr-5">
                            <div class="text-2xl font-bold text-white leading-tight">
                                {{ $event->start->format('j') }}
                            </div>
                            <div class="text-xl font-medium text-white uppercase tracking-wide">
                                {{ $event->start->format('M') }}
                            </div>
                        </div>

                        <!-- Event Info (Title + Description) -->
                        <div class="min-w-0 flex-1">
                            <h3 class="text-lg font-semibold text-white mb-1 line-clamp-1">
                                {{ $event->title }}
                            </h3>
                            <p class="text-sm text-gray-200 line-clamp-2">
                                {{ $event->summary }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
