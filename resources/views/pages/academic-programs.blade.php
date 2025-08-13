<x-page page="academic">
    <!-- Load Animate.css for scroll animations -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <style>
        /* Custom floating animation */
        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        .bg-hero-gradient {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 50%, #06b6d4 100%);
        }

        .wave-bg {
            background: url('https://assets.website-files.com/62d4a5d4f8b3cf646c475c4b/62d4a5d4f8b3cf3d0d475d7c_wave-bg.svg') no-repeat bottom;
            background-size: 100% 80px;
            background-position: bottom;
        }
    </style>


        <div class="container mx-auto lg:px-6   relative ">

            @php
                $courses = loadJson('faculties_courses');
            @endphp

            <!-- Courses Section -->
            <section class=" lg:p-6 rounded-xl  my-8">
                <header class="bg-giit rounded-t-lg text-white p-2 py-4 m-0">
                    <h2 class="text-2xl font-bold mb-6 text-center">
                        GLOBAL Institute of Information Technology & Business, Makerere and TEAM University
                        announce the following joint programmes for 2025 / 2026

                    </h2>
                </header>

                <!-- Main Accordion for Faculties -->
                <div class="ui styled fluid !rounded-none !bg-gray-800 accordion" id="faculties-accordion">
                    @foreach ($courses as $faculty => $levels)
                        <div class="title !p-5 !text-white active lg:!text-2xl heading">
                            <i class="dropdown icon"></i>
                            {{ $faculty }}
                        </div>
                        <div class="content active">
                            <!-- Nested Accordion for Program Levels -->
                            <div class="ui styled fluid !bg-gray-900  accordion">
                                @foreach ($levels as $level => $programs)
                                    @if (count($programs) > 0)
                                        <div class="title  !text-white">
                                            <i class="dropdown icon"></i>
                                            {{ $level }}
                                        </div>
                                        <div class="content !bg-gray-800">
                                            <ul class="list-disc   ml-6">
                                                @foreach ($programs as $course)
                                                    <li class="text-gray-300">{{ $course }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            @push('footer.js.accordion')
                <script src="js/semantic/semantic.min.js"></script>
                <script>
                    $(document).ready(function() {
                        // Initialize both main and nested accordions
                        $('#faculties-accordion').accordion({
                            exclusive: false
                        });
                        //$('#faculties-accordion .accordion').accordion({ exclusive: false });
                    });
                </script>
            @endpush

        </div>
        <div class=" w-full lg:w-[85%] mx-auto my-6 grid grid-cols-1 lg:grid-cols-2 gap-3">
 @include('pages.partials.learning-option')
       @include('pages.partials.entry-requirements')
        </div>

<div class="w-full mx-auto  lg:p-6 p-4 shadow-xl border-2 border-giit text-white relative overflow-hidden"
     style="background-image:url({{ asset('images/bg/global2.jpg') }})">
          <div    style="background-image:
            radial-gradient(circle at 2px 2px, rgba(255, 255, 255, 0.2) 2px, transparent 0),
            linear-gradient(135deg, #8b4389db,#8b4389b3, #622260);
          background-size: 40px 40px, auto;"
          class="absolute top-0 bottom-0 right-0 left-0 h-full w-full"
          >

          </div>

    <div class="relative z-[1]">
        @include('pages.partials.fees-structure')
    </div>
</div>


</x-page>
