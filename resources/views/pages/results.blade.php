<x-page page="search" :header="false">


<section class="w-full my-10 p-4">
    @isset($courses)
        @if($courses->isEmpty())
            <div class="container lg:w-[75%] mx-auto text-center py-12">
                <div class="bg-white rounded-lg shadow-md p-8">
                    <div class="flex flex-col items-center">
                        <div class="mb-6">
                            <i class="search icon text-6xl text-gray-400"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">No courses found</h2>
                        <p class="text-gray-600 mb-6 max-w-md">
                            We couldn't find any courses matching your search criteria. Try adjusting your search terms or filters to find what you're looking for.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="{{ url('/') }}" class="ui primary button">
                                <i class="home icon"></i>
                                Back to Home
                            </a>
                            <a href="{{ url('/career-courses') }}" class="ui button">
                                <i class="list icon"></i>
                                View All Courses
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="container lg:w-[75%] mx-auto">
                <div class="">
                    <h2 class="heading text-4xl p-4">Courses</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 p-4">
                    @foreach ($courses as $course)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300 border border-gray-200 relative">
                            <!-- Level Label - Now positioned on the box corner -->
                            <div class="absolute top-0 right-0 transform !p-4 translate-x-5 -translate-y-5 z-[1]">
                                <span class="ui {{ $course->level === 'short course' ? 'yellow' : ($course->level === 'certificate' ? 'teal' : 'blue') }} label">
                                    {{ ucfirst($course->level) }}
                                </span>
                            </div>

                            <!-- Course Image -->
                            <div class="relative h-48 overflow-hidden">
                                @if ($course->image)
                                    <img src="{{ $course->image }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center">
                                        <span class="text-white text-xl font-bold">{{ $course->code }}</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Course Content -->
                            <div class="p-5">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-xl font-bold text-gray-800 line-clamp-2">{{ $course->title }}</h3>
                                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded ml-2">
                                        {{ $course->credits }} credits
                                    </span>
                                </div>

                                <div class="flex items-center text-sm text-gray-600 mb-3">
                                    <span class="mr-3"><i class="book icon"></i> {{ $course->code }}</span>
                                    @if ($course->duration)
                                        <span><i class="clock icon"></i> {{ $course->duration }}</span>
                                    @endif
                                </div>

                                @if ($course->description)
                                    <p class="text-gray-600 mb-4 line-clamp-2">{{ $course->description }}</p>
                                @endif

                                <div class="flex flex-wrap gap-2 mb-4">
                                    @if ($course->department)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                            {{ $course->department->name }}
                                        </span>
                                    @endif
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        {{ $course->menu_group }}
                                    </span>
                                </div>

                                <div class="flex justify-between items-center border-t pt-4">
                                    @if ($course->fee)
                                        <div class="text-lg font-bold text-gray-900">
                                            UGX {{ number_format($course->fee, 0) }}
                                        </div>
                                    @else
                                        <div class="text-lg font-bold text-green-600">
                                            Free
                                        </div>
                                    @endif

                                    <div class="flex space-x-2">
                                        @if ($course->capacity)
                                            <span class="text-sm text-gray-500">
                                                <i class="users icon"></i> {{ $course->capacity }} seats
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <a href="{{ $course->url}}" class="w-full ui blue button">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>


        @endif
    @else
        @include('pages.partials.course')
    @endisset
</section>

</x-page>
