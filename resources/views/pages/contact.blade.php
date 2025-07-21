<x-page page="contact">
    @php
        $data = loadJson('pages/contact');
    @endphp

<section class="w-full">

    <x-panel class="py-10 w-full lg:w-[80%] mx-auto bg-gray-50 shadow-sm ">

        @slot('left')
            <div class="w-full">
                <h2 class="heading text-3xl">Get in touch with Gi-IT</h2>
                <ul class="w-full lg:w-[85%] bg-gray-800 p-5 ">
                    @foreach ($data['contacts'] as $contact)
                        <li class="flex py-3 text-gray-100 {{ $loop->last ?'' : 'border-b' }} border-dotted justify-start space-x-7 items-center text-2xl">
                            <i class="{{ $contact['icon'] }} text-gray-100"></i> <span>{{ $contact['text'] }}</span>
                        </li>
                    @endforeach
                </ul>

            </div>

        @endslot

        @slot('right')
            <div class="bg-white border-2   p-3">
                <img class="object-fill" src="{{ asset('images/bg/global.jpg') }}" alt="{{ config('app.name') }}">
            </div>
        @endslot
    </x-panel>

    <x-panel class="my-10 w-full lg:w-[80%] mx-auto">

        @slot('left')
        <h2 class="heading text-2xl">Find us on Map</h2>
            <div
                class="shadow-lg  rounded-lg w-full relative mt-4 p-3 bg-white">
                <iframe class="bg-cover" style="background-image: url({{ asset('images/giit-map.png') }})"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.748087744!2d32.56907127496448!3d0.3399625496567031!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x177dbb9e30a8d9cf%3A0xa51b33c849418da1!2sHaruna%20towers%20kubiri%20makerere%20opposite%20hass%20petrol%20station!5e0!3m2!1sen!2sug!4v1748112436076!5m2!1sen!2sug"
                    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        @endslot

        @slot('right')
            <div x-data="contactForm()" class=" px-7 shadow-lg rounded-lg w-full">
                <x-contact-form />
            </div>
        @endslot
    </x-panel>




    <x-panel style="background-image: url({{ asset('images/pattern5.svg') }})"
        class=" w-full  overlay py-0 before:bg-orange-300/95 bg-giit-orange white-overlay ">
        <img src="{{ asset('images/tilt.svg') }}" class="underlay !w-full" alt="">

        @slot('left')
            <div class="min-h-[200px] underlay p-7">
                <img class="rounded-lg border-4 border-[#e29849]" src="{{ asset('images/bg/ready2.jpg') }}" alt="">
            </div>
        @endslot
        @slot('right')
            <div class="min-h-[200px] py-7 underlay">
                <h2 class="heading text-3xl">Opening Hours</h2>
                <ul class="w-full lg:w-[75%] p-4">
                    @foreach ($data['hours'] as $item)
                        <li class="flex justify-between border-b border-giit border-dotted py-1 text-giit text-xl my-2">
                            <span>{{ $item['day'] }}</span>
                            <span>
                                <i class="fas fa-clock    "></i> {{ $item['open'] }} &mdash; {{ $item['close'] }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endslot
    </x-panel>
    </section>
<script>
    function contactForm() {
        return {
            form: {
                name: '',
                email: '',
                subject: '',
                message: ''
            },
            errors: {},
            loading: false,
            successMessage: '',

            async submitForm() {
                this.loading = true;
                this.errors = {};
                this.successMessage = '';

                try {
                    const response = await axios.post('{{ route('contact.submit') }}', this.form);
                    this.successMessage = response.data.message;
                    this.form = {
                        name: '',
                        email: '',
                        subject: '',
                        message: ''
                    };
                } catch (error) {
                    if (error.response.status === 422) {
                        this.errors = error.response.data.errors;
                    } else {
                        this.successMessage = 'An unexpected error occurred. Please try again.';
                    }
                }

                this.loading = false;
            }
        }
    }
</script>
</x-page>
