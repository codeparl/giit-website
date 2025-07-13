<div class="p-0 bg-giit/35 relative">
    <div class="text-giit w-full pt-20 mx-auto  my-0 text-center relative ">
        <h6 class=" font-notolight uppercase wow fadeInUp text-lg lg:text-3xl">Featured News</h6>
        <h2 class="heading  font-notobold text-3xl lg:text-5xl wow fadeInUp">What’s Happening at
            <strong class="text-[#DA9347] normal-case">{{ _(config('app.name')) }}</strong>
        </h2>
    </div>
    <x-slideshow :options="[
        'slidesToShow' => 3,
        'slidesToScroll' => 3,
        'arrows' => true,
        'dots' => false,
        'responsive' => [
            [
                'breakpoint' => 1024,
                'settings' => [
                    'slidesToShow' => 2,
                    'slidesToScroll' => 1,
                ],
            ],
            [
                'breakpoint' => 768,
                'settings' => [
                    'slidesToShow' => 1,
                    'slidesToScroll' => 1,
                ],
            ],
        ],
    ]" class="flex !justify-center py-10 w-full mx-auto lg:w-[75%] items-start "
        id="news_slide">
        @php
            $newsItems = \App\Models\NewsItem::latest()->limit(3)->get();

        @endphp
        @foreach ($newsItems as $item)
            <x-news :title="$item->title" :date="$item->date->format('d F Y')" :text="$item->summary"
                :url="'/giit-news/' . _h(strtolower($item->title)).'?id='.$item->id" class="!w-[95%] lg:!mx-4"
                :image="asset($item->image)" />
        @endforeach
    </x-slideshow>
</div>
