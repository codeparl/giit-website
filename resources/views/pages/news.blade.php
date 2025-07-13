<x-page page="news">

    @isset($newsItem)
        <div class="w-[75%]  mx-auto py-5 min-h-[200px]">
            <header class="">
                <h2 class="!text-giit !uppercase ui header dividing  text-3xl">{{ $newsItem->title }}</h2>

            </header>
            <x-panel class=" w-full !justify-between">

                @slot('left')
                    <div class="w-full pl-0">
                        <p class="prose w-full !text-left">{{ $newsItem->summary }}</p>
                    </div>
                    <div class="content prose">
                        {!! $newsItem->content ?? '' !!}
                    </div>
                @endslot

                @slot('right')
                    <div class="w-full bg-blue-100 h-[450px] bg-cover bg-no-repeat"
                        style="background-image: url({{ asset($newsItem->image) }})">


                    </div>
                @endslot
            </x-panel>




        </div>
    @else
        <div class="flex !justify-center py-10 w-full mx-auto lg:w-[75%] flex-wrap items-start">
            @foreach ($newsItems as $item)
                <x-news :title="$item->title" :date="$item->date->format('d F Y')" :text="$item->summary" :url="'/giit-news/' . _h(strtolower($item->title)) . '?id=' . $item->id"
                    class=" lg:!mx-4 w-full shadow-md border md:w-[27%] xl:w-30%" :image="asset($item->image)" />
            @endforeach
        </div>

    @endisset

</x-page>
