 @push('head.styles.general')
     <style>
            .ql-editor {
                font-family: 'Inter', sans-serif;
                font-size: 1rem;
                line-height: 1.6;
                color: #374151;
            }
            .ql-editor h1, .ql-editor h2, .ql-editor h3 {
                margin-top: 1.5em;
                margin-bottom: 0.75em;
                font-weight: 600;
            }
            .ql-editor h1 { font-size: 2rem; }
            .ql-editor h2 { font-size: 1.5rem; }
            .ql-editor h3 { font-size: 1.25rem; }
            .ql-editor p { margin-bottom: 1.25em; }
            .ql-editor ul, .ql-editor ol {
                padding-left: 1.5em;
                margin-bottom: 1.25em;
            }
            .ql-editor li { margin-bottom: 0.5em; }
            .ql-editor a {
                color: #3b82f6;
                text-decoration: underline;
            }
            .ql-editor img {
                max-width: 100%;
                height: auto;
                margin: 1rem 0;
                border-radius: 0.375rem;
            }
            .ql-editor blockquote {
                border-left: 4px solid #e5e7eb;
                padding-left: 1rem;
                margin: 1rem 0;
                color: #6b7280;
            }
        </style>
 @endpush
 <div class="max-w-6xl mx-auto">
        <!-- Course Header -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="flex flex-col md:flex-row gap-6">
                <!-- Course Image -->
                <div class="w-full md:w-1/3">
                    @if($course->image)
                        <img src="{{ $course->image }}" alt="{{ $course->title }}" class="w-full h-auto rounded-lg shadow-sm">
                    @else
                        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 h-48 rounded-lg flex items-center justify-center">
                            <span class="text-white text-xl font-bold">{{ $course->code }}</span>
                        </div>
                    @endif
                </div>

                <!-- Course Meta -->
                <div class="w-full md:w-2/3">
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2.5 py-0.5 rounded-full mb-2">
                                {{ $course->level }}
                            </span>
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $course->title }}</h1>
                            <p class="text-gray-600 mb-4">{{ $course->description }}</p>
                        </div>
                        <div class="text-right">
                            @if($course->fee)
                                <div class="text-2xl font-bold text-indigo-700">UGX {{ number_format($course->fee, 0) }}</div>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">Free</span>
                            @endif
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-4 mt-4">
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                <i class="fas fa-book-open mr-1"></i> {{ $course->credits }} Credits
                            </span>
                            @if($course->duration)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                <i class="fas fa-clock mr-1"></i> {{ $course->duration }}
                            </span>
                            @endif
                            @if($course->department)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                <i class="fas fa-university mr-1"></i> {{ $course->department->name }}
                            </span>
                            @endif
                        </div>

                        <div class="flex flex-wrap gap-4">
                            <a href="{{ route('application') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                <i class="fas fa-bookmark mr-2"></i> Enroll Now
                            </a>
                            <a href="#" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                                <i class="fas fa-share-alt mr-2"></i> Share
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Course Content - Quill Editor Output -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b border-gray-200">Course Content</h2>
            <div class="ql-editor editor">
                {!! $course->content !!}
            </div>
        </div>

        <!-- Quill Editor CSS -->


        <!-- Related Courses -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b border-gray-200">Related Courses</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($relatedCourses as $related)
                <div class="border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition">
                    <a href="{{ Str::beforeLast(url()->current(),'/') . '/' . Str::slug($related->title) . '?id=' . $related->id }}">
                        @if($related->image)
                        <img src="{{ $related->image }}" alt="{{ $related->title }}" class="w-full h-40 object-cover">
                        @else
                        <div class="w-full h-40 bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center">
                            <span class="text-white font-bold">{{ $related->code }}</span>
                        </div>
                        @endif
                        <div class="p-4">
                            <h3 class="font-bold text-lg mb-1 line-clamp-2">{{ $related->title }}</h3>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">{{ $related->credits }} Credits</span>
                                @if($related->fee)
                                <span class="text-sm font-bold">UGX {{ number_format($related->fee, 0) }}</span>
                                @else
                                <span class="text-sm font-bold text-green-600">Free</span>
                                @endif
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
