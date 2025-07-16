@props(['title' => '', 'date' => '', 'text' => '', 'image' => '', 'url' => ''])

<div
    {{ $attributes->merge(['class' => 'm-[0px_0_40px] mx-2 w-[300px] shadow rounded-lg wow fadeInUp p-2 flex flex-col  bg-white ]']) }}>
    <div style="background-image: url({{ $image }})"
        class="image w-full rounded-t-lg mx-auto pb-[75%] bg-cover bg-no-repeat bg-center "></div>
    <div class="p-4">
        <h6 class="news-date text-gray-500 px-0"> <i class="fas fa-calendar-alt text-giit"></i> {{ $date }}</h6>
        <h5 class="heading px-0">{{ $title }}</h5>
        <div class="news-body text-gray-600 prose ">
            {!! truncate($text, 210, 'javascript:', 'text-blue-500 read-more whitespace-nowrap') !!}
        </div>
<a href="{{ $url }}"
   class="inline-flex items-center px-0 py-3 news-read-more uppercase text-sm font-semibold rounded-lg transition-all duration-300 ease-in-out group hover:translate-x-1">
  <span class="letter-spacing-transition group-hover-letter-spacing-wide">
    {{ __('read more') }}
  </span>
  <i class="fas fa-angle-right fa-sm ml-2 transform translate-x-0 group-hover:translate-x-1 transition-all duration-300 ease-in-out"></i>
</a>

    </div>



</div>
