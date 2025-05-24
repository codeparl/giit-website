@props([
    'url' => 'https://www.youtube.com/embed/j77wT96jHCI',
    'image' => 'https://www.jqueryscript.net/dummy/4.jpg',
    'id',
])

@push('head.styles.general')
    <link href="{{ asset('js/youtube-overlay.css') }}" rel="stylesheet">
@endpush

<div class="relative w-full h-full">
    <div class="absolute inset-0 bg-black opacity-50"></div>
    <div class="absolute inset-0 flex items-center justify-center">
        <button id="{{ $id }}_trigger" class=" relative rounded-full p-2">
            <svg class="w-16 h-16 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15.91 11.672a.375.375 0 0 1 0 .656l-5.603 3.113a.375.375 0 0 1-.557-.328V8.887c0-.286.307-.466.557-.327l5.603 3.112Z" />
            </svg>

        </button>
    </div>
    <img id="{{ $id }}" class="object-cover w-full" src="{{ $image }}"
        data-videourl="{{ $url }}">
</div>

<script src="{{ asset('js/youtube-overlay.js') }}"></script>
<script>
    $(function() {

        var img = $("#" + @js($id));
        var configObject = {
            closeIcon: '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>',
            sourceUrl: img.attr("data-videourl"),
            triggerElement: "#" + @js($id) + '_trigger',
            progressCallback: function() {
                console.log("Callback Invoked.");
            }
        };

        var videoBuild = new YoutubeOverlayModule(configObject);
        videoBuild.activateDeployment();

    })
</script>
