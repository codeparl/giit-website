<x-page page="facilities">


    <div x-data="facilitiesPage()" x-init="init()" class="bg-white mx-auto w-full lg:w-[80%]">

    <!-- Hero Section -->
    <section class="bg-cover bg-center  text-white" style="background-image: url('/images/giit-campus-banner.jpg')">
        <div class="container mx-auto text-center">
            <h1 class="text-4xl font-bold mb-4">Our Facilities</h1>
            <p class="text-lg max-w-2xl mx-auto">Explore the modern facilities that support innovation, learning, and success at GI-IT.</p>
        </div>
    </section>

  <!-- Facilities Grid -->
<section class="py-16 bg-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-semibold text-center mb-12">Key Facilities</h2>

        <div class="grid w-full   place-items-center grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <template x-for="facility in facilities" :key="facility.title">
                <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                    <img :src="facility.image" alt="" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2" x-text="facility.title"></h3>
                        <p class="text-gray-700" x-text="facility.description"></p>
                    </div>
                </div>
            </template>
        </div>
    </div>
</section>

    <!-- Gallery -->
    <section class="py-16">
        <div class="container mx-auto text-center">
            <h2 class="text-3xl font-semibold mb-8">Facility Gallery</h2>
            <div class="flex flex-wrap justify-center gap-4">
                <template x-for="image in galleryImages" :key="image">
                    <a :href="image" target="_blank">
                        <img :src="image" class="rounded shadow w-48 h-32 object-cover hover:scale-105 transition" />
                    </a>
                </template>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="bg-giit-600 text-white py-12 my-10 text-center">
        <h2 class="text-2xl font-semibold mb-4">Want to Experience Our Campus?</h2>
        <p class="mb-6">Schedule a campus tour or apply now to become part of the GI-IT experience.</p>
        <a href="{{ route('application') }}" class="bg-white text-blue-600 px-6 py-3 rounded-xl font-bold">Apply Now</a>
    </section>

</div>

<script>
    function facilitiesPage() {
        return {
            facilities: @json(App\Models\Facility::where('is_active',true)->get()),
            galleryImages: [],
            init() {

                //get facilities images
                this.galleryImages = this.facilities.map(facility => facility.image);
            }
        }
    }
</script>

</x-page>
