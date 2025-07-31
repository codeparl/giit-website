<x-admin-page-layout>

    <section class="w-full px-10">
        <div class="ui form bg-white segment raised">
            @include('dashboard.scroll-form')
        </div>

        <!-- Dashboard Grid -->
        <div class="flex-1 p-6 overflow-y-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach ($menuLinks['menu']['Website'] as $key => $subItem)
                    @if (is_array($subItem) && isset($subItem['url']) && $key !== 'icon' && $key !== 'text' && $key !== 'shade')
                        <a href="{{ $subItem['url'] }}">
                            <div
                                class="bg-white p-5 rounded-lg shadow hover:shadow-md transition-shadow border border-gray-200">
                                <div class="flex items-center">
                                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 12a4 4 0 100-8 4 4 0 000 8z"></path>
                                            <path fill-rule="evenodd"
                                                d="M10 2a8 8 0 100 16 8 8 0 000-16zm0 14a6 6 0 110-12 6 6 0 010 12z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-medium text-gray-800">{{ $key }}</h3>
                                        <p class="text-sm text-gray-500 mt-1">{{ $subItem['summary'] }}</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endif
                @endforeach

            </div>
        </div>

    </section>
</x-admin-page-layout>
