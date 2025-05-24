<div {{$attributes->merge(['class'=>'m-0 !z-[5] hidden translate-x-[-50%] text-white items-center left-[50%] lg:flex
    flex-col absolute lg:bottom-[10px]
    xl:bottom-[50px]'])}}>
    <h6 style="text-shadow:0 2px 4px rgba(0, 0, 0, 0.5) " class=" relative uppercase m-0  text-[16px]">Take a tour </h6>

    <div class=" my-[5px] mx-[10px] border-l-4 h-[50px] xl:h-[80px] border-white border-dashed"></div>

    <a @click.prevent="scrollToSection('#findyourway')" href="#findyourway"
        class="text-white findway no-underline hover:text-orange-300 z-[2] block  h-[32px] w-[32px] text-[16px] rounded-full border-2 border-white relative  ">
        <i class="fas fa-chevron-down fa-lg  "></i>
    </a>
</div>
