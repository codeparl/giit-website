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

<x-page page="gallery" >

    <div
        class="w-full lg:w-[80%] mx-auto bg-gray-100 min-h-[200px] flex flex-col items-center justify-center pt-2 mt-3 ">
        <x-gallery-cat />

  @if (count($gallery) > 0)
        <div id="lightgallery" class="bg-white relative filtr-container w-full !h-[1000px] overflow-y-auto  ">
            @foreach ($gallery as $item)
                <a class="mx-2 my-2  relative  after:absolute after:top-0 after:bottom-0 before:z-[1] after:left-0 after:w-full after:transition-all after:duration-300 hover:after:bg-badge1/50 block transition-all duration-300  overflow-hidden group  before:transition-all before:duration-300  before:translate-y-[10px] before:translate-x-0 before:translate-z-0 hover:before:translate-y-0  hover:before:translate-x-0 hover:before:opacity-100  filtr-item  before:absolute before:bg-[#006699] before:bottom-0 before:w-full before:h-[10px]"
                    data-category="{{ $item->category }}" data-sub-html="{{ $item->subHtml }}" href="{{ $item->src }}">
                    <img width="400" alt="{{ $item->caption }}" src="{{ $item->src }}" />
                    <div class="caption hidden">
                        <p>{{ $item->caption }} </p>
                    </div>
                    <h2
                        class=" z-[1] font-extrabold text-white text-xl opacity-0  uppercase text-left group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300 translate-y-[-30px] translate-x-0 absolute bottom-0 left-0 p-4 w-full">
                        {{ $item->caption }}</h2>
                </a>
            @endforeach

        </div>

    </div>
    <script src="{{ asset('js/jquery.filterizr.min.js') }}"></script>
    <script>
        lightGallery(document.getElementById('lightgallery'), {
            hash: false,
            showMaximizeIcon: true,
            appendSubHtmlTo: ".lg-item",
            slideDelay: 400,
            plugins: [lgZoom, lgThumbnail],
            thumbWidth: 60,
            thumbHeight: "40px",
            thumbMargin: 4,
            thumbnail: true,
            speed: 500,
            subHtmlSelectorRelative: true,

        });

        const options = {
            delayMode: 'progressive',
            easing: 'ease-out',
            filter: 'all',
            gutterPixels: 20,
            gridItemsSelector: '.filtr-item',
            layout: 'sameSize',
        };
        const filterizr = new Filterizr('.filtr-container', options);


        $('.gallery-nav li').each(function() {
            console.log('fooo')
            $('.gallery-nav li:gt(0) ').find('a')
                .addClass('text-[#006699] bg-transparent').end().on('click', function() {
                    $('.gallery-nav li').find('a')
                        .addClass('text-[#006699] bg-transparent')
                        .removeClass('text-badge1 lg:bg-badge1 lg:text-white');

                    $(this).find('a')
                        .addClass('text-badge1 lg:bg-badge1 lg:text-white')
                        .removeClass('text-[#006699] bg-transparent');
                });


        })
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

</x-page>
