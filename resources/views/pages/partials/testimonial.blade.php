<div class="max-w-sm mx-auto hover-zoom bg-white border shadow-lg rounded-2xl p-6 text-center">
    <!-- Profile Image -->
    <div class="flex justify-center ">
        <img width="90" src="{{ $story['image'] }}" alt="Profile"
            class="!w-24 !h-24 !max-w-24 rounded-full border-4 border-white shadow-md">
    </div>

    <!-- Name and Position -->
    <div class="mt-4">
        <h3 class="text-xl text-giit font-semibold ">{{ $story['name'] }}</h3>
        <p class="text-sm text-gray-500">{{ $story['position'] }}</p>
    </div>

    <!-- Testimonial Text -->
    <p class="mt-4 text-gray-600 text-sm">{{ $story['story'] }}</p>

    <!-- Star Ratings -->
    <div class="flex justify-center mt-4 text-yellow-400">
        @for ($i = 1; $i <= $story['rating']; $i++)
            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                <path
                    d="M10 15l-5.878 3.09 1.122-6.545L.488 6.91l6.566-.955L10 0l2.946 5.955 6.566.955-4.756 4.635 1.122 6.545z" />
            </svg>
        @endfor

    </div>
</div>
