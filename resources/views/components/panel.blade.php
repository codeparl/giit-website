    <section {{ $attributes->merge(['class' => 'w-full  ']) }}>
          {{ $slot }}
        <div class="inner-panel w-full lg:w-[80%]  mx-auto flex lg:space-x-4  flex-col justify-between flex-wrap lg:flex-row">

            <div class="relative p-0  w-full lg:w-[53%] ">
                {{ $left }}
            </div>

            <div class="  relative w-full  lg:w-[45%]">
                {{ $right }}
            </div>
        </div>
    </section>
