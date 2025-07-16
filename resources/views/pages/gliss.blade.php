<x-page page="gliss">
    <!-- Hero Section -->


    <!-- Programs Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Skills Development Programs</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    We offer a diverse range of project-based programs to equip students with practical skills
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach([
                    ['icon' => '💻', 'title' => 'Web Design', 'description' => 'Learn HTML, CSS, JavaScript and build responsive websites from scratch'],
                    ['icon' => '🎨', 'title' => 'Graphics Design', 'description' => 'Master Adobe tools and design principles for print and digital media'],
                    ['icon' => '👗', 'title' => 'Fashion & Design', 'description' => 'Develop skills in garment construction, pattern making and fashion illustration'],
                    ['icon' => '🍳', 'title' => 'Food & Nutrition', 'description' => 'Learn culinary arts, food preparation and nutritional science'],
                    ['icon' => '🎤', 'title' => 'Media & Public Speaking', 'description' => 'Develop communication skills for broadcasting, journalism and public presentations'],
                    ['icon' => '📱', 'title' => 'Phone Repair', 'description' => 'Gain technical skills in mobile device maintenance and troubleshooting']
                ] as $program)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-all duration-300 border-t-4 border-accent">
                    <div class="p-6">
                        <div class="w-16 h-16 bg-lightaccent rounded-full flex items-center justify-center mb-4 text-2xl">
                            {{ $program['icon'] }}
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $program['title'] }}</h3>
                        <p class="text-gray-600">{{ $program['description'] }}</p>
                    </div>
                    <div class="px-6 pb-4">
                        <a href="#" class="text-primary font-medium hover:text-secondary inline-flex items-center group">
                            Learn more
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a href="#" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-primary hover:bg-secondary transition-colors duration-200 group">
                    View All Programs
                    <svg xmlns="http://www.w3.org/2000/svg" class="ml-3 -mr-1 h-5 w-5 transform group-hover:translate-x-1 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-16 bg-primary text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4">What Our Students Say</h2>
                <p class="text-xl text-lightaccent max-w-3xl mx-auto">
                    Hear from students who have benefited from our project-based programs
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach([
                    ['name' => 'Aisha Mohamed', 'program' => 'Web Design', 'quote' => 'The web design program gave me practical skills I now use to build websites for local businesses.'],
                    ['name' => 'Omar Farouk', 'program' => 'Phone Repair', 'quote' => 'I learned how to diagnose and fix mobile devices, and now I have my own small repair business.'],
                    ['name' => 'Fatima Abdullah', 'program' => 'Fashion & Design', 'quote' => 'The hands-on projects helped me develop my fashion line that I showcase at local events.']
                ] as $testimonial)
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-accent/20 hover:border-accent/40 transition-all duration-300">
                    <div class="mb-4 text-accent">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <p class="text-blue-50 mb-4">"{{ $testimonial['quote'] }}"</p>
                    <div class="mt-4">
                        <p class="font-bold text-white">{{ $testimonial['name'] }}</p>
                        <p class="text-lightaccent">{{ $testimonial['program'] }} Student</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>


</x-page>
