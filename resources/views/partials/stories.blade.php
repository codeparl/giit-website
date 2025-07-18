<style>
     #giit-testimonial  .owl-nav button{
        color:#8B4389 !important;
     }
</style>
<section class="w-full my-20 px-3 sm:p-0">

    <div class="w-full lg:w-[80%] mx-auto">

        <div class="text-center prose w-full my-10 mx-auto flex flex-col items-start justify-start md:w-[50%] ">
            <h2 class="heading  !text-center !px-0 w-full text-shadow text-3xl"><span class="">What our
                    students</span> <span class="text-yellow-600">say about us</span></h2>
            <p class=" text-center text-xl text-gray-600 ">
                Our students’ experiences reflect the quality of training and support they receive at GI-IT.
            </p>
        </div>

        <div class="w-full">
            <x-carousel x-data="{}" name="staff" id="giit-testimonial" class="w-full mt-5 mx-auto md:w-[75%]">
                @each('pages.partials.testimonial', \App\Models\Story::where('is_featured',1)->get(), 'story')
            </x-carousel>
            <div class="text-center w-full">
                <a href="{{ route('menu.top.stories') }}"
                class="inline-block mt-6  px-5 py-2 bg-giit text-white text-sm font-medium rounded-full shadow hover:bg-giit-600 transition">
                View More
            </a>
            </div>
        </div>

    </div>

</section>
