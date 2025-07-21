
   <div class="w-full lg:w-[75%]  mx-auto py-5 min-h-[200px]">
            <header class="py-5">
                <h2 class="!text-giit !uppercase ui header dividing  text-3xl">{{ $department->name  }}</h2>

            </header>
            <x-panel class=" !w-full !justify-between">

                @slot('left')
                    <div class="w-full pl-0 py-5">
                        <p class=" w-full !text-left">{{ $department->description }}</p>
                    </div>
                    <div class="content  max-w-full prose editor">
                        {!! $department->content ?? '' !!}
                    </div>
                @endslot

                @slot('right')
                    <div class="w-full border-[15px] outline outline-1  outline-gray-300 shadow-lg border-white  h-[450px] bg-center bg-cover bg-no-repeat"
                        style="background-image: url({{ asset($department->image) }})">

                    </div>
                @endslot
            </x-panel>

        </div>
