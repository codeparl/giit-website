@push('swiper')
    <!-- Swiper CSS -->
<link rel="stylesheet" href="{{ asset('js/swiper-bundle.min.css') }}">

<!-- Swiper JS -->
<script src="{{ asset('js/swiper-bundle.min.js') }}"></script>
@endpush
<x-page page="department">

    <section class="">
        @isset($department)
            @include('pages.partials.department', ['department' => $department])
        @else
            <div class="flex flex-col md:flex-row py-3  flex-wrap justify-between w-full lg:w-[80%] mx-auto">
                @foreach ($departments as $department)
                    <div
                        class="md:m-[0px_0_40px] mx-auto md:mx-4 w-[300px] md:w-[410px]  rounded-lg wow fadeInUp p-0 flex flex-col  bg-white " >
                        <div style="background-image: url({{ $department->image }})"
                            class="image w-full  mx-auto pb-[50%] bg-cover bg-no-repeat bg-center "></div>
                        <div class="p-4 px-0">
                            <h5 class="heading px-0">{{ $department->name }}</h5>
                            <div class="news-body my-4 prose ">
                                {{ $department->description }}
                            </div>
                            <div class="news-read-more !my-7 uppercase">
                                <a class="button ui transition-all duration-300 ease-linear border-giit rounded-none bg-giit text-white hover:text-giit hover:bg-white "
                                    href="{{ url('departments/' . Str::slug($department->name)) . '?id=' . $department->id }}">{{ __('Read More') }}

                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endisset
    </section>
</x-page>
