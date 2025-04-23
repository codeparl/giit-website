@props(['title'=>'title','text'=>'text goes here'])
<div style="background-image: url({{ asset('images/bg-1.jpg') }})"
class="w-full mx-auto  bg-red-700  overflow-hidden  p-0 relative">
    <section
        class="matrix
     before:pt-[100px] before:top-0 before:h-[calc(100%_-_200px)]
         text-center before:block before:bg-giit-800/85 before:lg:bg-gray-800/85
          before:w-[100%] before:absolute before:left-0 relative
          ">

        <div id="findyourway" class="  px-3   flex  flex-col ">
            <div class=" w-full mt-5  lg:w-1/2 mx-auto text-center z-[1] ">
                <h1 class="heading text-2xl font-notobold flex justify-center items-center wow fadeInUp  mb-6  text-white">

                    <span> {{ $title }}</span>
                </h1>
                <p class="prose font-notoligter  wow fadeInUp text-xl text-white mx-auto w-full lg:text-2xl">
                 {{ $text }}
                </p>
                <x-button text="Explore Our Programs" :url="route('menu.primary.programs')" classes=" hover:bg-transparent text-white !border-white  " class=" wow fadeInUp " />
            </div>
            <x-image-box  />
        </div>
    </section>
</div>
