<x-page page="admissions">

@php
    $reasons = [
        [
            'icon' => 'fa-solid fa-award',
            'title' => 'Accredited & Recognized',
            'description' => "Certified by Uganda's Ministry of Education and trusted by leading institutions.",
        ],
        [
            'icon' => 'fa-solid fa-chalkboard-user',
            'title' => 'Hands-On Learning',
            'description' => 'Practical sessions, real-world projects, and skills you can use immediately.',
        ],
        [
            'icon' => 'fa-solid fa-hand-holding-dollar',
            'title' => 'Affordable & Accessible',
            'description' => 'Flexible fees and scholarships ensure no one is left behind.',
        ],
    ];
@endphp

<!-- Why Choose GI-IT Section -->
<section class="py-12 md:py-16 mt-7 bg-giit/95 relative overflow-hidden">
    <!-- Background pattern -->
    <div style="background-image: url({{ asset('images/temple.svg') }})"
        class="absolute inset-0 opacity-10 bg-repeat z-0"></div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-left relative z-[1]">
        <h2 class="text-3xl sm:text-4xl font-bold font-notobold text-white mb-8 sm:mb-12">Why Choose GI-IT?</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 text-left">
            @foreach ($reasons as $reason)
                <div class="bg-giit/80 shadow-lg sm:shadow-2xl rounded-sm p-5 sm:p-6 border border-dotted relative z-10 hover:scale-[1.02] transition-transform duration-300">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 flex items-center justify-center rounded-full bg-giit text-white text-xl sm:text-2xl mb-3 sm:mb-4 shadow">
                        <i class="{{ $reason['icon'] }} text-3xl sm:text-4xl"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-semibold text-white mb-2">{{ $reason['title'] }}</h3>
                    <p class="text-white text-sm sm:text-base">{{ $reason['description'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

@php
    $programs = [
        [
            'title' => 'Academic Programs',
            'description' => 'Comprehensive diploma and certificate programs designed to prepare students for academic excellence.',
            'image' => asset('images/campus.jpg'),
            'link' => '/programs/academic',
        ],
        [
            'title' => 'Career Programs',
            'description' => 'Industry-aligned programs focusing on employable skills and real-world readiness.',
            'image' => asset('images/comp.jpg'),
            'link' => '/programs/career',
        ],
        [
            'title' => 'Short Courses',
            'description' => 'Flexible short-term courses for professionals and students to upgrade their tech skills.',
            'image' => asset('images/Library1.jpg'),
            'link' => '/programs/short-courses',
        ],
    ];
@endphp

<!-- Our Programs Section -->
<section class="py-12 md:py-16 bg-giit-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl text-giit heading font-notobold font-bold mb-8 sm:mb-10">Our Programs</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 justify-center">
            @foreach (loadJson('courses') as $name => $course)
                <div class="w-full max-w-sm sm:w-auto mx-auto bg-white shadow-md sm:shadow-lg rounded-sm overflow-hidden hover:shadow-xl transition-shadow duration-300">
                    <div class="flex flex-col sm:flex-row items-center h-full">
                        <!-- Image -->
                        <div class="w-full sm:w-1/2 h-48 sm:h-full">
                            <img src="{{ asset('images/'.$course['image']) }}" alt="{{ $course['title'] }}"
                                class="w-full h-full object-cover">
                        </div>

                        <!-- Text Content -->
                        <div class="w-full sm:w-1/2 p-4 space-y-2">
                            <h3 class="text-base sm:text-lg font-bold text-gray-800">{{ $course['title'] }}</h3>
                            <p class="text-xs sm:text-sm text-gray-600">{{ $course['text'] }}</p>
                            <a href="{{ route($course['name']) }}"
                                class="inline-flex items-center px-0 py-2 sm:py-3 news-read-more uppercase text-xs sm:text-sm font-semibold rounded-lg transition-all duration-300 ease-in-out group hover:translate-x-1">
                                <span class="letter-spacing-transition group-hover-letter-spacing-wide">
                                    {{ __('Learn More') }}
                                </span>
                                <i class="fas fa-angle-right fa-sm ml-2 transform translate-x-0 group-hover:translate-x-1 transition-all duration-300 ease-in-out"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('partials.whoweare')

<!-- Application Process Section -->
<section class="py-12 md:py-16 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl sm:text-4xl font-bold text-center text-giit mb-4 sm:mb-6 font-notobold">Admission Process</h2>
        <p class="text-base sm:text-lg text-gray-600 text-center mb-8 sm:mb-12 max-w-3xl mx-auto">Follow these simple steps to complete your application and join our institution</p>

        <div class="relative">
            <!-- Progress line -->
            <div class="hidden md:block absolute top-1/2 left-0 right-0 h-1 bg-gray-200 transform -translate-y-1/2"></div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-4 sm:gap-6 md:gap-4 lg:gap-8">
                @foreach ([
                    ['step' => '1', 'title' => 'Application Form', 'desc' => 'Complete our online application form with your details', 'icon' => '📝'],
                    ['step' => '2', 'title' => 'Submit Documents', 'desc' => 'Upload required academic documents and certificates', 'icon' => '📄'],
                    ['step' => '3', 'title' => 'Pay Fee', 'desc' => 'Submit the non-refundable application fee', 'icon' => '💳'],
                    ['step' => '4', 'title' => 'Review', 'desc' => 'Wait for our team to review your application', 'icon' => '⏳'],
                    ['step' => '5', 'title' => 'Enroll', 'desc' => 'Complete registration by paying tuition fees', 'icon' => '🎓']
                ] as $item)
                    <div class="relative group">
                        <!-- Step connector (mobile) -->
                        <div class="sm:hidden md:hidden absolute -bottom-4 left-1/2 transform -translate-x-1/2 w-0.5 h-6 bg-gray-200"></div>

                        <div class="bg-white rounded-lg sm:rounded-xl p-4 sm:p-6 shadow-md sm:shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300 h-full flex flex-col items-center text-center">
                            <!-- Step indicator -->
                            <div class="w-12 h-12 sm:w-16 sm:h-16 rounded-full bg-orange-100 flex items-center justify-center mb-3 sm:mb-4 relative z-[1] group-hover:bg-orange-200 transition-colors duration-300">
                                <span class="text-xl sm:text-2xl">{{ $item['icon'] }}</span>
                            </div>

                            <!-- Step number -->
                            <div class="w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-giit-600 text-white flex items-center justify-center font-bold text-xs sm:text-sm mb-1 sm:mb-2">{{ $item['step'] }}</div>

                            <h3 class="text-base sm:text-lg font-bold text-gray-800 mb-1 sm:mb-2">{{ $item['title'] }}</h3>
                            <p class="text-xs sm:text-sm text-gray-600">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="text-center mt-8 sm:mt-12">
            <a href="{{ route('application') }}" class="inline-block border-2 border-giit hover:scale-105 sm:hover:scale-110 transition-all duration-300 text-giit font-medium py-2 px-6 sm:py-3 sm:px-8 rounded-sm shadow-md hover:shadow-lg text-sm sm:text-base">
                Begin Your Application
            </a>
        </div>
    </div>
</section>

<!-- Fees & Scholarships Section -->
<section class="py-12 md:py-16 bg-gray-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8 sm:mb-12">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-800 mb-3 sm:mb-4">Fees & Scholarships</h2>
            <p class="text-base sm:text-lg text-gray-600 max-w-3xl mx-auto">We offer flexible payment plans and limited sponsorships for outstanding students to make education accessible.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            <!-- Certificate Courses -->
            <div class="bg-white rounded-lg sm:rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow duration-300 border-l-4 border-blue-500">
                <div class="p-5 sm:p-6">
                    <div class="flex items-center mb-3 sm:mb-4">
                        <div class="bg-blue-100 p-2 sm:p-3 rounded-full mr-3 sm:mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-gray-800">Certificate Courses</h3>
                    </div>
                    <p class="text-sm sm:text-base text-gray-600 mb-3 sm:mb-4">Short-term programs focused on practical skills development</p>
                    <div class="bg-blue-50 p-3 sm:p-4 rounded-lg">
                        <p class="text-blue-600 font-semibold text-sm sm:text-base">UGX 350,000 – 600,000</p>
                        <p class="text-xs sm:text-sm text-gray-500">per semester</p>
                    </div>
                </div>
                <div class="px-5 sm:px-6 pb-4">
                    <a href="#" class="text-blue-600 font-medium hover:text-blue-800 transition-colors inline-flex items-center text-sm sm:text-base">
                        Learn more
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Diploma Courses -->
            <div class="bg-white rounded-lg sm:rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow duration-300 border-l-4 border-green-500">
                <div class="p-5 sm:p-6">
                    <div class="flex items-center mb-3 sm:mb-4">
                        <div class="bg-green-100 p-2 sm:p-3 rounded-full mr-3 sm:mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                            </svg>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-gray-800">Diploma Courses</h3>
                    </div>
                    <p class="text-sm sm:text-base text-gray-600 mb-3 sm:mb-4">Comprehensive programs for in-depth knowledge and career preparation</p>
                    <div class="bg-green-50 p-3 sm:p-4 rounded-lg">
                        <p class="text-green-600 font-semibold text-sm sm:text-base">UGX 700,000 – 1,200,000</p>
                        <p class="text-xs sm:text-sm text-gray-500">per semester</p>
                    </div>
                </div>
                <div class="px-5 sm:px-6 pb-4">
                    <a href="#" class="text-green-600 font-medium hover:text-green-800 transition-colors inline-flex items-center text-sm sm:text-base">
                        Learn more
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Short Courses -->
            <div class="bg-white rounded-lg sm:rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow duration-300 border-l-4 border-purple-500">
                <div class="p-5 sm:p-6">
                    <div class="flex items-center mb-3 sm:mb-4">
                        <div class="bg-purple-100 p-2 sm:p-3 rounded-full mr-3 sm:mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-gray-800">Short Courses</h3>
                    </div>
                    <p class="text-sm sm:text-base text-gray-600 mb-3 sm:mb-4">Focused training programs for specific skills and quick learning</p>
                    <div class="bg-purple-50 p-3 sm:p-4 rounded-lg">
                        <p class="text-purple-600 font-semibold text-sm sm:text-base">UGX 150,000 – 300,000</p>
                        <p class="text-xs sm:text-sm text-gray-500">one-time fee</p>
                    </div>
                </div>
                <div class="px-5 sm:px-6 pb-4">
                    <a href="#" class="text-purple-600 font-medium hover:text-purple-800 transition-colors inline-flex items-center text-sm sm:text-base">
                        Learn more
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-12 md:py-16 relative overflow-hidden">
    <!-- Decorative background elements -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-giit-100 to-indigo-50 opacity-90"></div>
        <div style="background-image: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxkZWZzPjxwYXR0ZXJuIGlkPSJwYXR0ZXJuIiB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHBhdHRlcm5Vbml0cz0idXNlclNwYWNlT25Vc2UiIHBhdHRlcm5UcmFuc2Zvcm09InJvdGF0ZSg0NSkiPjxyZWN0IHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCIgZmlsbD0icmdiYSgyMTYsMTgwLDI1NCwwLjA1KSIvPjwvcGF0dGVybj48L2RlZnM+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0idXJsKCNwYXR0ZXJuKSIvPjwvc3ZnPg==')"
         class="absolute top-0 right-0 w-1/3 h-full"></div>
        <div class="absolute bottom-0 left-0 w-32 h-32 bg-blue-200 rounded-full filter blur-3xl opacity-30"></div>
        <div class="absolute top-20 right-20 w-64 h-64 bg-indigo-200 rounded-full filter blur-3xl opacity-20"></div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-[1]">
        <div class="text-center mb-8 sm:mb-12">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-3 sm:mb-4">Frequently Asked Questions</h2>
            <p class="text-base sm:text-lg text-gray-700 max-w-2xl mx-auto">Find quick answers to common questions about admissions, programs, and student life.</p>
        </div>

        <div class="space-y-3 sm:space-y-4">
            <!-- FAQ Item 1 -->
            <div class="group bg-white/90 backdrop-blur-sm rounded-lg sm:rounded-xl shadow-sm hover:shadow-md transition-all duration-200 overflow-hidden border border-gray-200/80">
                <button class="w-full px-4 py-3 sm:px-6 sm:py-5 text-left focus:outline-none" aria-expanded="false" aria-controls="faq-1">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-800">Can I apply online?</h3>
                        <svg class="h-5 w-5 text-gray-500 group-hover:text-blue-600 transform transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </button>
                <div id="faq-1" class="px-4 pb-4 sm:px-6 sm:pb-5 hidden">
                    <p class="text-sm sm:text-base text-gray-600">Yes. You can fill our <a href="{{ route('application') }}" class="text-blue-600 hover:text-blue-800 font-medium transition-colors">online application form</a> or visit our campus for in-person application assistance.</p>
                </div>
            </div>

            <!-- FAQ Item 2 -->
            <div class="group bg-white/90 backdrop-blur-sm rounded-lg sm:rounded-xl shadow-sm hover:shadow-md transition-all duration-200 overflow-hidden border border-gray-200/80">
                <button class="w-full px-4 py-3 sm:px-6 sm:py-5 text-left focus:outline-none" aria-expanded="false" aria-controls="faq-2">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-800">Do you offer weekend classes?</h3>
                        <svg class="h-5 w-5 text-gray-500 group-hover:text-blue-600 transform transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </button>
                <div id="faq-2" class="px-4 pb-4 sm:px-6 sm:pb-5 hidden">
                    <p class="text-sm sm:text-base text-gray-600">Yes. Weekend and evening classes are available for most programs. Our flexible scheduling options help working professionals balance education with other commitments.</p>
                </div>
            </div>

            <!-- FAQ Item 3 -->
            <div class="group bg-white/90 backdrop-blur-sm rounded-lg sm:rounded-xl shadow-sm hover:shadow-md transition-all duration-200 overflow-hidden border border-gray-200/80">
                <button class="w-full px-4 py-3 sm:px-6 sm:py-5 text-left focus:outline-none" aria-expanded="false" aria-controls="faq-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-800">Is accommodation available?</h3>
                        <svg class="h-5 w-5 text-gray-500 group-hover:text-blue-600 transform transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </button>
                <div id="faq-3" class="px-4 pb-4 sm:px-6 sm:pb-5 hidden">
                    <p class="text-sm sm:text-base text-gray-600">We maintain partnerships with several nearby hostels and apartments that offer student housing at affordable rates. Our student services office can provide recommendations based on your budget and preferences.</p>
                </div>
            </div>

            <!-- FAQ Item 4 -->
            <div class="group bg-white/90 backdrop-blur-sm rounded-lg sm:rounded-xl shadow-sm hover:shadow-md transition-all duration-200 overflow-hidden border border-gray-200/80">
                <button class="w-full px-4 py-3 sm:px-6 sm:py-5 text-left focus:outline-none" aria-expanded="false" aria-controls="faq-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-800">Can I pay tuition in installments?</h3>
                        <svg class="h-5 w-5 text-gray-500 group-hover:text-blue-600 transform transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </button>
                <div id="faq-4" class="px-4 pb-4 sm:px-6 sm:pb-5 hidden">
                    <p class="text-sm sm:text-base text-gray-600">Yes. We offer flexible payment plans that allow you to pay tuition in 2-4 installments per semester. Special arrangements can be made for students with demonstrated financial need.</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-8 sm:mt-12">
            <p class="text-gray-700 mb-4 sm:mb-6 text-sm sm:text-base">Didn't find what you were looking for?</p>
            <a href="/contact" class="inline-flex items-center px-4 py-2 sm:px-6 sm:py-3 border border-transparent text-sm sm:text-base font-medium rounded-md shadow-sm text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 transition-all duration-200">
                Contact Our Admissions Team
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5 ml-1 sm:ml-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>
    </div>
</section>

<script>
    document.querySelectorAll('[aria-controls^="faq-"]').forEach(button => {
    button.addEventListener('click', () => {
        const answer = document.getElementById(button.getAttribute('aria-controls'));
        const isExpanded = button.getAttribute('aria-expanded') === 'true';

        // Toggle answer visibility
        answer.classList.toggle('hidden');

        // Update ARIA attributes
        button.setAttribute('aria-expanded', !isExpanded);

        // Rotate chevron icon
        const icon = button.querySelector('svg');
        icon.classList.toggle('rotate-180');
    });
});
</script>


</x-page>
