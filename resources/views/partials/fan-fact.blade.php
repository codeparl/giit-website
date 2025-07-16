@php
    $facts = [
        [
            'icon' => 'fas fa-graduation-cap',
            'value' => '1,200+',
            'label' => 'Graduates Trained',
            'color' => 'text-blue-700 hover:text-blue-900',
            'bg' => 'bg-blue-50',
            'border' => 'border-blue-200',
        ],
        [
            'icon' => 'fas fa-chalkboard-teacher',
            'value' => '30+',
            'label' => 'Practical Courses',
            'color' => 'text-green-700 hover:text-green-900',
            'bg' => 'bg-green-50',
            'border' => 'border-green-200',
        ],
        [
            'icon' => 'fas fa-calendar-check',
            'value' => '15',
            'label' => 'Years of Excellence',
            'color' => 'text-yellow-600 hover:text-yellow-800',
            'bg' => 'bg-yellow-50',
            'border' => 'border-yellow-200',
        ],
        [
            'icon' => 'fas fa-smile-beam',
            'value' => '98%',
            'label' => 'Student Satisfaction',
            'color' => 'text-purple-700 hover:text-purple-900',
            'bg' => 'bg-purple-50',
            'border' => 'border-purple-200',
        ],
    ];
@endphp

<!-- Fun Facts Section -->
<section class="py-16 bg-[#f8fafb]">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-wrap justify-center items-center gap-6">
            @foreach ($facts as $fact)
                <div class="w-80 lg:w-[23%] flex items-start gap-3 bg-[#EFEEF2] rounded-xl p-6 py-12 transition group">
                    <div class="w-20 h-20 flex items-center justify-center p-5 group-hover:bg-giit rounded-full bg-white transition duration-300 ease-out text-giit group-hover:text-white">
                        <i class="{{ $fact['icon'] }} text-3xl"></i>
                    </div>
                    <div class="text-center">
                        <h3 class="text-4xl text-giit-800 font-notobold font-extrabold">{{ $fact['value'] }}</h3>
                        <p class="text-base text-gray-500 mt-1">{{ $fact['label'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

