<x-page page="products">

    <div x-data="productGallery()" class="w-full">


    <!-- Featured Projects Section -->
    <section class="py-12 bg-gray-100">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-2xl font-semibold mb-6">Featured Projects</h2>
            <div class="grid md:grid-cols-3 gap-6">
                <template x-for="prod in featured" :key="prod.title">
                    <div class="bg-white rounded-lg shadow p-4">
                        <img :src="prod.image" alt="" class="w-full h-48 object-cover rounded">
                        <h2 class="text-xl font-semibold mt-4" x-text="prod.title"></h2>
                        <p class="text-sm text-gray-500" x-text="prod.category"></p>
                        <p class="mt-2 text-gray-600 text-sm" x-text="prod.description"></p>
                    </div>
                </template>

            </div>
        </div>
    </section>

    <!-- Product Gallery Section -->
    <section class="py-12" >
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-2xl font-semibold mb-4">Browse All Projects</h2>
            <div class="mb-6 flex flex-wrap gap-2">
                <button class="px-4 py-2 bg-giit-600 text-white rounded hover:bg-giit-700"
                        :class="{ 'bg-giit-900': activeCategory === 'All' }"
                        @click="filter('All')">All</button>
                <template x-for="cat in categories" :key="cat">
                    <button class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300"
                            :class="{ 'bg-giit-600 text-white': activeCategory === cat }"
                            @click="filter(cat)"
                            x-text="cat"></button>
                </template>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <template x-for="product in filteredProducts" :key="product.title">
                    <div class="bg-white rounded-lg shadow p-4">
                        <img :src="product.image" alt="" class="w-full h-48 object-cover rounded">
                        <h2 class="text-xl font-semibold mt-4" x-text="product.title"></h2>
                        <p class="text-sm text-gray-500" x-text="product.category"></p>
                        <p class="mt-2 text-gray-600 text-sm" x-text="product.description"></p>
                    </div>
                </template>
            </div>

            <div class="mt-10 text-center text-gray-600" x-show="filteredProducts.length === 0">
                No products found in this category.
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="bg-white py-12">
        <div class="max-w-5xl mx-auto px-4 text-center">
            <h2 class="text-2xl font-bold mb-6">What Our Students Say</h2>
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-gray-50 shadow rounded p-6">
                    <p class="italic">"Creating my own fashion line from scratch has been the most empowering part of my journey at GI-IT."</p>
                    <p class="mt-4 font-semibold">— Sarah A., Fashion & Design</p>
                </div>
                <div class="bg-gray-50 shadow rounded p-6">
                    <p class="italic">"The hands-on skills I gained in web development helped me land an internship right after graduation."</p>
                    <p class="mt-4 font-semibold">— Mark K., ICT Student</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="bg-giit-600 py-12 text-white text-center">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-3xl font-bold mb-4">Support Talent. Sponsor or Buy a Student Project.</h2>
            <p class="mb-6">Partner with GI-IT to give student innovations a market. From websites to handcrafted products, help bring their skills to life.</p>
            <a href="{{ route('menu.top.contact') }}" class="bg-white text-giit px-6 py-3 rounded font-semibold hover:bg-gray-100">Get In Touch</a>
        </div>
    </section>
</div>
    <script>
        function productGallery() {
            return {
                activeCategory: 'All',
                categories: ['Fashion & Design', 'Culinary Arts', 'ICT & Innovation', 'Crafts', 'Agriculture'],
                products: @json($products),
                featured:[],
                get filteredProducts() {
                    if (this.activeCategory === 'All') return this.products;
                    return this.products.filter(p => p.category === this.activeCategory);
                },
                init(){

                    this.featured =  this.products.filter(p=> p.is_featured == 1  )

                },
                filter(category) {
                    this.activeCategory = category;
                }
            }
        }
    </script>

</x-page>
