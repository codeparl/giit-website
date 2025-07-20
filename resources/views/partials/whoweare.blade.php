<section class="w-full lg:w-[80%] mx-auto my-20">
    <div class="flex flex-col lg:flex-row justify-between items-center relative gap-10 ">
        <!-- Image Section -->

        <div
            class="relative w-full lg:w-1/2 md:h-[550px]
            before:content-[''] before:w-[85%] before:md:block before:absolute before:inset-0
             before:z-0 before:border-[30px] before:hidden before:border-giit
        ">


            <!-- Image itself -->
            <div
                class="relative w-full md:w-[95%] bg-transparent flex md:h-[550px] flex-col items-center justify-center z-[1] md:-right-[50px]   rounded-xl overflow-hidden ">
                <img src="{{ asset('images/bg/ready2.jpg') }}" alt="Image"
                    class="w-full h-auto object-cover rounded-md block">
            </div>
        </div>


        <!-- Content Section -->
        <div class="w-full lg:w-[45%] space-y-5 z-[1]">
            <span class="text-sm font-bold font-notomedium text-giit uppercase tracking-wide">Admission Requirements</span>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">
                Everything you need to know before applying to GI-IT's programs
            </h2>
            <ul class="list-none list-inside text-gray-700 pl-0 space-y-4">
                <ul class="space-y-3">
                    <li class="flex items-start gap-2">
                        <i class="fas fa-chevron-right text-giit mt-1"></i>
                        <span><strong>Certificate Programs:</strong> Completion of O-Level or equivalent.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-chevron-right text-giit mt-1"></i>
                        <span><strong>Diploma Programs:</strong> A-Level certificate or Certificate in a related
                            field.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-chevron-right text-giit mt-1"></i>
                        <span><strong>Short Courses:</strong> Open to all. No prior academic qualification
                            required.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-chevron-right text-giit mt-1"></i>
                        <span>Basic English proficiency for all programs.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-chevron-right text-giit mt-1"></i>
                        <span>National ID or valid identification for registration.</span>
                    </li>
                </ul>
            </ul>
            <a href="{{ route('application') }}"
                class="inline-flex items-center px-6 py-3 bg-giit text-white font-semibold rounded-sm shadow
          duration-300 ease-in-out letter-spacing-transition  hover:letter-spacing-wide">
                Apply Now
                <i class="fas fa-angle-right fa-sm ml-2 transform translate-x-0 group-hover:translate-x-1 transition-all duration-300 ease-in-out"></i>
            </a>
        </div>
    </div>
</section>
