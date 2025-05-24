@props(['active'=>'','title'=>'', 'icon'=>''])
<div class="title capitalize!p-0 {{ $active }} relative">
    <h6 {{ $attributes->merge(['class'=>" heading p-5"]) }}>
        <span class="text-2xl lg:text-3xl"> <i class="icon {{ $icon }}"></i> {{ $title }}</span>   <span class="absolute right-[50px] m-icon top-[50%]"><i class="fas {{ $active ? 'fa-angle-up' : 'fa-angle-down' }} fa-lg  "></i></span>

    </h6>
</div>
  <div class="content {{ $active }}   p-0 ">
      <div class=" w-full mx-auto">
        {{ $slot }}
      </div>
</div>
