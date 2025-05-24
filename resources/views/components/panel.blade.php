    <section
    {{ $attributes->merge(['class'=>'w-full  mx-auto flex  flex-col justify-between flex-wrap lg:flex-row']) }}>
        <div  class="relative   w-full lg:w-[55%] ">
         {{ $left }}
        </div>

        <div class="  relative w-full lg:w-[45%]">
           {{ $right }}
        </div>
    </section>
