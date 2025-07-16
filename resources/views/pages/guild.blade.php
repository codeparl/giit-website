<x-page page="guild">
<!-- Student Guild Leadership Section -->
<section class="py-16 bg-giit-100">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8"
         x-data="{
            guildLeaders:{{ App\Models\GuildMember::where('is_active',true)->get() }}
        }">
        <h2 class="text-3xl heading font-semibold text-center mb-12">Guild Leadership</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
            <template x-for="leader in guildLeaders" :key="leader.name">
                <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                    <img :src="leader.image" class="w-24 h-24 mx-auto rounded-full mb-4 object-cover" alt="">
                    <h3 class="text-xl font-bold mb-1" x-text="leader.name"></h3>
                    <p class="text-blue-700 font-medium mb-2" x-text="leader.position"></p>
                    <p class="text-sm text-gray-600" x-text="leader.bio"></p>
                </div>
            </template>
        </div>
    </div>
</section>

<!-- Mission and Vision -->
<section class="bg-white py-16">
    <div class="max-w-4xl mx-auto text-center px-6">
        <h2 class="text-3xl heading font-semibold mb-6">Our Mission & Vision</h2>
        <p class="text-lg text-gray-700 mb-4">We aim to foster a supportive, inclusive, and empowered student body through effective leadership and meaningful engagement.</p>
        <p class="text-lg text-gray-700">Our vision is a GI-IT where every student has a voice and the opportunity to thrive in all aspects of campus life.</p>
    </div>
</section>

<!-- Services / Activities -->
<section class="bg-giit-100 py-16">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl font-semibold heading text-center mb-10">What We Do</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            <div class="p-6 bg-white rounded-lg shadow">
                <h4 class="text-xl font-bold mb-2">Advocacy</h4>
                <p class="text-gray-700">We represent student interests to the administration and help resolve academic or welfare issues.</p>
            </div>
            <div class="p-6 bg-white rounded-lg shadow">
                <h4 class="text-xl font-bold mb-2">Events</h4>
                <p class="text-gray-700">From fresher’s week to talent shows, we organize activities that build unity and fun.</p>
            </div>
            <div class="p-6 bg-white rounded-lg shadow">
                <h4 class="text-xl font-bold mb-2">Welfare</h4>
                <p class="text-gray-700">We ensure students' needs are heard — including sanitation, meals, and accommodation.</p>
            </div>
        </div>
    </div>
</section>

<!-- Join / Contact -->
<section class="bg-blue-900 text-white py-16">
    <div class="text-center max-w-xl mx-auto px-4">
        <h2 class="text-3xl font-bold mb-4">Get Involved</h2>
        <p class="mb-6">Want to join the student guild or contact a leader? Reach out today — we’re here for you.</p>
        <a href="mailto:guild@giit.ac.ug" class="bg-white text-blue-900 font-semibold px-6 py-3 rounded hover:bg-gray-200">Email the Guild</a>
    </div>
</section>

</x-page>
