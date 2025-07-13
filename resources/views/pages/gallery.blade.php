@push('head.styles.general')
    <link rel="stylesheet" href="{{ asset('js/gallery/css/lightgallery-bundle.min.css') }}">
    <style>
        .inline-gallery-container {
            width: 100%;


            height: 0;
            padding-bottom: 65%;
        }

        .lightGallery-captions h4 {
            transform: translate3d(60px, 0, 0px);
        }

        .lightGallery-captions p {
            transform: translate3d(-60px, 0, 0px);
        }

        .lightGallery-captions h4,
        .lightGallery-captions p {
            opacity: 0;
        }

        .lg-current .lightGallery-captions h4,
        .lg-current .lightGallery-captions p {
            transform: translate3d(0, 0, 0px);
        }

        .lg-current .lightGallery-captions h4,
        .lg-current .lightGallery-captions p {
            opacity: 1;
        }

        .lg-slide-progress .lightGallery-captions h4 {
            transform: translate3d(-60px, 0, 0px);
        }

        .lg-slide-progress .lightGallery-captions p {
            transform: translate3d(60px, 0, 0px);
        }

        .lg-slide-progress .lightGallery-captions h4,
        .lg-slide-progress .lightGallery-captions p {
            opacity: 0;
        }

        .lightGallery-captions h4,
        .lightGallery-captions p {
            transition: transform 0.4s ease-in-out, opacity 0.4s ease-in;
        }

        .lg-current .lightGallery-captions h4,
        .lg-current .lightGallery-captions p {
            transition-delay: 500ms;
        }

        .lg-current.lg-slide-progress .lightGallery-captions h4,
        .lg-current.lg-slide-progress .lightGallery-captions p {
            transition-delay: 0ms;
        }
    </style>
@endpush
<script src="{{ asset('js/gallery/lightgallery.umd.js') }}"></script>
<script src="{{ asset('js/gallery/plugins/thumbnail/lg-thumbnail.umd.js') }}"></script>
<script src="{{ asset('js/gallery/plugins/zoom/lg-zoom.umd.js') }}"></script>
<script src="{{ asset('js/gallery/plugins/autoplay/lg-autoplay.umd.js') }}"></script>

<x-page page="gallery" :header="false">

    <div class="w-full bg-gray-100 min-h-[200px] flex flex-col items-center justify-center pt-2 mt-3 ">

        @if (count($galleryItems) > 0)
            <div id="inline-gallery-container" class="inline-gallery-container"></div>

            <script>
                const $lgContainer = document.getElementById("inline-gallery-container");
                const inlineGallery = lightGallery($lgContainer, {
                    container: $lgContainer,
                    dynamic: true,
                    hash: false,
                    closable: false,
                    showMaximizeIcon: true,
                    appendSubHtmlTo: ".lg-item",
                    slideDelay: 400,
                    plugins: [lgZoom, lgThumbnail, lgAutoplay],
                    dynamicEl: @js($galleryItems),
                    thumbWidth: 60,
                    thumbHeight: "40px",
                    thumbMargin: 4,
                    thumbnail: true,
                    // mode: 'lg-scale-up'
                });


                setTimeout(() => {
                    inlineGallery.openGallery();
                }, 200);
            </script>
        @else
            <div class="p-4 bg-yellow-100 text-yellow-800 border border-yellow-300 rounded text-center">
                <p class="mb-2">No galleries found.</p>
                <a href="http://giit.test/admin/website/galleries"
                    class="inline-block bg-blue-600 text-white px-4 py-2 text-sm rounded hover:bg-blue-700 transition">
                    Upload Galleries
                </a>
            </div>
        @endif
    </div>
</x-page>
