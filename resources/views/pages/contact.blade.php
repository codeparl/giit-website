<x-page page="contact">

    <x-panel>

        @slot('left')

        @endslot

         @slot('right')
            <div style="background-image: url({{ asset('images/bg/global.jpg') }})"
            class="bg-cover min-h">

            </div>
        @endslot
    </x-panel>

</x-page>
