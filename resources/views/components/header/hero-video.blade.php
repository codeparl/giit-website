<article class="relative  aspect-w-4 aspect-h-3 md:aspect-w-8 md:aspect-h-5 xl:aspect-w-16 xl:aspect-h-9 ">
    @php
    $vid = asset('images/hero/videos/'.config('app.video'));
    $poster = asset('images/kyaddondoss-aerial.webp');
    @endphp
    <x-videos.video style="" id="hero-video" :source="['mp4'=>$vid]" :poster="$poster"
        class="w-full max-w-full   block translate-y-[57px] top-0 left-0  object-cover h-full" />
</article>
