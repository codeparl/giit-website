<x-page page="alumni">
    <section class="w-full  my-10 p-4">
        <div class="container lg:w-[75%] mx-auto ">
            <div class="flex flex-col space-y-20 ">
                <x-alumnus :alumnus="$alumnus" :button="false">
                    @if ($alumnus->story)
                        <h2 class="heading text-2xl">My story</h2>
                        <div class="w-full editor">
                            {!! $alumnus->story !!}
                        </div>
                    @endif

                </x-alumnus>
            </div>
        </div>


    </section>

</x-page>
