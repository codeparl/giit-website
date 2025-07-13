<x-app-layout>
      @section('title')
     {{ Str::title(basename(request()->path())) }}
   @endsection
   <x-page-header  />


   <div class="page container  w-full px-0 lg:w-[75%] min-h-[200px] mx-auto">
  @php
     // dd($page->sections )
  @endphp
    @foreach ($page->sections as $key=> $section)
        <section id="{{ $section['section'] }}">

            @foreach ($section['data']['blocks'] as $blocks)

            @switch( $blocks['type'])
                @case('paragraph')
                    <p class="prose">{{ $blocks['data']['text']  }}</p>
                    @break
                @case('header')
                <x-blocks.heading :data="$blocks['data']"  />
                    @break
                    @case('image')

                    <img
                    class=" {{ $blocks['data']['stretched'] ? 'w-full max-w-full block' : '' }} "
                    src="{{ $blocks['data']['file']['url'] }}" alt="">

                    @break

                     @case('list')
                     <ul>
                        @foreach ($blocks['data']['items'] as $item)
                        <li class=" {{ $blocks['data']['style'] == 'unordered' ? 'list-disc' : 'list-decimal' }}  ">{{ $item['content'] }}</li>

                        @endforeach

                     </ul>

                    @break
                       @case('twoColumns')
                       <div class="flex flex-col lg:flex-row justify-between w-full flex-wrap">
                       @foreach ($blocks['data']['itemContent'] as $item)
                           <div class="w-full border lg:w-[50%] min-h-[200px]">

                           </div>
                       @endforeach
                       </div>

                    @break
                @default

            @endswitch
            @endforeach

        </section>
    @endforeach




    </div>

   </x-app-layout>
