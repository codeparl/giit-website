<x-page page="posts" :image="isset($post) ? $post->image : null">

    <section class=" mb-10 pt-4 w-full ">
        @isset($post)
            <div class="flex flex-col justify-center w-full lg:w-[80%] mx-auto">

                <div class="py-10 my-7">
                    <h1 class="heading text-4xl px-0 ">{{ $post->title }}</h1>
                    <p class=""> {{ $post->excerpt }}</p>
                    <div class="w-full  my-5">
                        <img class="w-full max-w-full block" src="{{ asset($post->image) }}" alt="{{ $post->title }}">
                    </div>
                    <article class="prose editor">
                        {!! $post->content !!}
                    </article>
                </div>
            </div>
        @else
            <div class="flex flex-col justify-center w-full lg:w-[80%] mx-auto">
                @php
                    $first = $posts->first();
                    $other = $posts->filter(function ($p) use ($first) {
                        return $p->id !== $first->id;
                    });
                @endphp

                <div class="py-10 my-7">
                    <h2 class="heading normal-case px-0 ">{{ $first->title }}</h2>
                    <p class=""> {{ $first->excerpt }}</p>
                    <div class="w-full  my-5">
                        <img class="w-full max-w-full block" src="{{ asset($first->image) }}" alt="{{ $first->title }}">
                    </div>
                    <article class="prose editor">
                        {!! $first->content !!}
                    </article>
                </div>


                <x-blocks.post-grid :posts="$other" />
                     <div class="w-full mx-auto my-4 lg:w-[75%]">
        {{ $posts->links('pagination::tailwind') }}
    </div>
            </div>
        @endisset
    </section>

</x-page>
