@pushOnce('head.styles.owl')
    <link rel="stylesheet" href="{{ asset('js/owl/assets/owl.carousel.min.css') }}">
@endPushOnce
@push('head.styles.general')

<style>
    .prog-wrapper button.owl-dot {
        width: 50%;
        height: 3px;
        background-color: silver;
        display: inline-block;
    }

    .prog-wrapper button.owl-dot.active {
        display: inline-block;
        width: 100%;

        background-color: #1F2937;
    }

    .prog-wrapper .owl-buttons button,
    .story-wrapper .owl-buttons-2 button {
        font-size: 54px;
        display: inline-block;
        margin-top: -17px;
        color: #1F2937;

    }

    .story-wrapper .owl-buttons-2 button {
        margin: unset;
        position: relative;
        font-size: 74px;
    }

    .story-wrapper .owl-buttons-2 button.owl-next {
        margin-right: 0;
    }
</style>
@endpush
<div class="prog-wrapper">
    <div id="programs-slide" class="programs-slide  py-0 owl-carousel relative owl-theme   w-full mx-auto">
        @foreach (loadJson('programs') as $name => $program)
        <div class="program-item pr-[10px] rounded-xl wow fadeInUp  shadow-lg  mt-[40px]  ">
            <a class="pb-[75%] group rounded-xl shadow-[inset_0_-2px_4px_rgba(0,0,0,0.6)] hover:translate-y-[-10px] transition-all duration-500  bg-gray-300 bg-center block bg-cover bg-no-repeat w-full  box-border relative"
                href="{{route($program['name'])}}"
                style="background-image: url({{asset('images/programs/'. $program['image'])}})">
                <h6
                    class="w-full rounded-b-xl uppercase font-bold font-trade transition-all group-hover:text-orange-300 text-lg absolute bottom-0 text-white py-2 bg-giit-800/85 lg:bg-gray-800/85">
                    {{$name}} <i class="fas fa-angle-right fa-xs  "></i> </h6>
            </a>
        </div>
        @endforeach

    </div>
    <div
        class="owl-controls bg-white  left-[calc(50%_+_75px)] static mx-auto flex w-[calc(100%_+_40px)] h-[50px] items-center mt-0">
        <div class="owl-pagination  relative w-[70%] lg:w-[90%] flex h-auto  items-center justify-center"></div>
        <div class="owl-buttons relative ml-4 items-start h-auto justify-between w-[4%] flex"></div>
    </div>
</div>
@pushOnce('footer.js.owl')
    <script src="{{ asset('js/owl/owl.carousel.min.js') }}"></script>
@endPushOnce
<script>
    $(function(){

    $('#programs-slide').owlCarousel({
    //center: true,
    loop:true,
    navContainer: '.owl-buttons',
    stageOuterClass:"owl-wrapper-outer",
    dotsContainer:".owl-pagination",
    nav:true,

    margin:10,
    rewind:true,

    responsive:{
      0:{
        items:1

      },
      768:{
        items:2,

      },
      1024:{
        items:3,
dotsEach:4,
slideBy:2,
stagePadding: 120,
      }
    }
});


})
</script>

