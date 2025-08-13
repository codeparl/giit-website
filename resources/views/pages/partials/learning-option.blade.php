<div class="bg-giit/10 w-full py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <!-- Section Title -->
        <div class="text-center mb-10">
            <h2 class="text-3xl heading   font-notobold sm:text-4xl">
                 Flexible and Convenient Learning
            </h2>
            <p class="mt-3 text-lg text-gray-600">
                Choose the learning mode that fits your lifestyle and schedule.
            </p>
        </div>

        <!-- Learning Options -->
        <div class="space-y-6">

            @php
            $data  =  loadJson('learning_options');
                $learningOptions =$data['Flexible and Convenient Learning'];
                $distanceLearning =$data['Distance Learning'] ;
            @endphp

            <!-- Weekend & Day Schedules -->
            @foreach($learningOptions as $title => $description)
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-300">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $title }}</h3>
                    <p class="text-gray-600 leading-relaxed">{{ $description }}</p>
                </div>
            @endforeach

            <!-- Distance Learning (Collapsible) -->
            <div x-data="{ open: 0 }" class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <button

                    @click="open = !open"
                    class="w-full px-6 py-5 flex justify-between items-center font-semibold text-gray-800 bg-giit/35 hover:bg-giit/50 transition-colors duration-200"
                >
                    <span class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-giit" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Distance Learning
                    </span>
                    <svg
                        :class="{ 'rotate-180': open }"
                        class="w-5 h-5 text-giit transition-transform duration-300"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-show="open" x-collapse class="px-6 py-5 border-t border-gray-100">
                    <div class="space-y-5">
                        @foreach($distanceLearning as $mode => $desc)
                            <div class="ml-2 border-l-4 border-giit/50 pl-4">
                                <h4 class="text-lg font-medium text-giit">{{ $mode }}</h4>
                                <p class="text-gray-600 text-sm mt-1 leading-relaxed">{{ $desc }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

