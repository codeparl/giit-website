<div class="w-full lg:w-[75%]  mx-auto py-5 min-h-[200px]">
    <header class="py-5">
        <h2 class="!text-giit !uppercase ui header dividing  text-3xl">{{ $department->name }}</h2>

    </header>
    <x-panel class=" !w-full !justify-between">

        @slot('left')
            <div class="w-full pl-0 py-5">
                <p class=" w-full !text-left">{{ $department->description }}</p>
            </div>
            <div class="content  max-w-full prose editor">
                {!! $department->content ?? '' !!}
            </div>
        @endslot

        @slot('right')
            <div class="w-full border-[15px] outline outline-1  outline-gray-300 shadow-lg border-white  h-[450px] bg-center bg-cover bg-no-repeat"
                style="background-image: url({{ asset($department->image) }})">

            </div>
        @endslot
    </x-panel>


    @if ($department->courses->isNotEmpty())
        <div class="container mx-auto px-4 py-8 my-10 bg-giit/15">
            <h2 class="text-2xl !font-notobold heading  !text-giit font-bold  mb-6 ui dividing header">
                Courses in {{ $department->name }}
            </h2>

            <div class="w-full">
                <x-carousel x-data="{}" name="courses" id="giit-courses"
                    class="w-full mt-5 mx-auto md:w-[75%]">
                    @foreach ($department->courses as $course)
                        <div
                            class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300 ui card">
                            <div class="relative h-48 overflow-hidden">
                                @if ($course->image)
                                    <img src="{{ $course->image }}" alt="{{ $course->title }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div
                                        class="w-full h-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center">
                                        <span class="text-white text-xl font-semibold">No Image</span>
                                    </div>
                                @endif
                                <div
                                    class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                                    <h3 class="text-white text-lg font-bold">{{ $course->title }}</h3>
                                </div>
                            </div>

                            <div class="p-4">
                                <div class="flex items-center mb-2">
                                    <i class="clock icon text-gray-500"></i>
                                    <span class="text-sm text-gray-600 ml-2">{{ $course->duration }} months</span>
                                </div>

                                <p class="text-gray-700 mb-4 line-clamp-2">{{ $course->short_description }}</p>

                                <div class="flex justify-between items-center">
                                    <span class="ui teal label">UGX {{ number_format($course->fee) }}</span>

                                    <a href="{{ $course->url }}"
                                        class="ui primary button text-sm px-4 py-2 rounded hover:bg-blue-600 transition">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </x-carousel>
            </div>
        </div>
    @else
        <div class="ui warning message">
            <i class="info circle icon"></i>
            No courses available for this department yet.
        </div>
    @endif


    @if($department->staff->isNotEmpty())
<div class="container mx-auto px-4 py-12">
    <h2 class="text-3xl font-bold !text-giit mb-2 ui dividing header">
        Meet Our {{ $department->name }} Team
    </h2>
    <p class="text-gray-600 mb-8">Dedicated professionals driving excellence in our department</p>

    <div class="grid grid-cols-1 py-10 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        @foreach($department->staff->where('status', 'active') as $staff)
        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <!-- Staff Photo -->
            <div class="relative h-64 p-2 bg-gradient-to-br from-blue-50 to-indigo-50">
                @if($staff->photo)
                <img src="{{ $staff->photo }}" alt="{{ $staff->first_name }} {{ $staff->last_name }}"
                     class="w-full h-full object-top object-cover">
                @else
                <div class="w-full h-full flex items-center justify-center">
                    <div class="w-32 h-32 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500 text-4xl font-bold">
                        {{ strtoupper(substr($staff->first_name, 0, 1)) }}{{ strtoupper(substr($staff->last_name, 0, 1)) }}
                    </div>
                </div>
                @endif
            </div>

            <!-- Staff Details -->
            <div class="p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">{{ $staff->first_name }} {{ $staff->last_name }}</h3>
                        <p class="text-indigo-600 font-medium">{{ $staff->position }}</p>
                    </div>
                    @if($staff->hire_date)
                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                        Since {{ $staff->hire_date->format('Y') }}
                    </span>
                    @endif
                </div>

                <!-- Contact Info -->
                <div class="mt-4 space-y-2">
                    @if($staff->email)
                    <div class="flex items-center text-gray-600">
                        <i class="envelope icon text-gray-400 mr-2"></i>
                        <a href="mailto:{{ $staff->email }}" class="hover:text-indigo-600 hover:underline">
                            {{ $staff->email }}
                        </a>
                    </div>
                    @endif

                    @if($staff->phone)
                    <div class="flex items-center text-gray-600">
                        <i class="phone icon text-gray-400 mr-2"></i>
                        <a href="tel:{{ $staff->phone }}" class="hover:text-indigo-600">
                            {{ $staff->phone }}
                        </a>
                    </div>
                    @endif
                </div>

                <!-- Bio -->
                @if($staff->bio)
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-gray-600 text-sm line-clamp-3">{{ $staff->bio }}</p>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>
@else
<div class="ui info message">
    <i class="info circle icon"></i>
    No staff members currently listed for this department.
</div>
@endif

</div>
