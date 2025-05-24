@props(['menu'])
@foreach ($menu as $key => $menuItem)
@if (is_array($menuItem) && $menuItem['active'])
<div class="dz-card dz-card-bordered relative my-5 mx-3 hover-zoom py-5 dz-card-compact w-[210px]  bg-base-100 shadow-md">
    <div class="dz-card-body justify-between ">
        <div class="absolute leading-[2.5] icon-wrapp text-center p-3 {{ $menuItem['shade'] ?? '' }}   w-[50px] rounded-lg z-index-4 -top-3  ml-[30%] text-white">
            <i data-lucide="{{ $menuItem['icon'] }}"
            class="icon fas  {{ $menuItem['svg'] ? '' : $menuItem['icon'] }} "></i>
         </div>
         <a href="{{ $menuItem['url'] }}" class=" text-lg font-bold {{ $menuItem['text'] ?? '' }}  text-center  mt-[20px]  page block  ">
            <div class="font-trade">
                {{ strtoupper($key) }}
            </div>
            <div class="text-lg !font-normal !text-gray-700">
                {{ $menuItem['summary'] ?? '' }}
            </div>
        </a>

    </div>
</div>

@endif
@endforeach

<script>
    $(function(){
      $('.icon-wrapp').find('svg')
    .addClass('!stroke-white !w-10 !h-10')
    })
</script>
