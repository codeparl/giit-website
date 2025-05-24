@props(['id', 'name' => ''])

<div id="{{ $id }}" {{ $attributes->merge(['class'=>'owl-carousel  owl-theme']) }}>
    {{ $slot }}
</div>

@pushOnce('head.styles.general')
    <link rel="stylesheet" href="{{ asset('js/owl/assets/owl.carousel.min.css') }}">
    <style>

        .owl-carousel .owl-dots {

            text-align: center;
            align-self: center;
        }

        .owl-carousel button.owl-dot span {
            border-radius: 50%;
            background-color: #000;
            width: 5px;
            height: 5px;
            display: inline-block;
            margin: 0px 5px;
        }

        .owl-carousel button.active span {
            width: 8px;
            height: 8px;
            padding-top: 1.5px;
        }

        .owl-carousel {
            position: relative;
        }

        .owl-carousel .owl-nav button.owl-next span {
            top: 32%;
            border-radius: 50%;
            font-size: 36px;
            color: var(--primary-color);
            right: -80px;
            width: 60px;
            height: 60px;
            line-height: 60px;
            text-align: center;
            display: inline-block;
            background-color: var(--hover-color);
            position: absolute;
        }

        .owl-carousel .owl-nav button.owl-prev span {
            top: 32%;
            border-radius: 50%;
            font-size: 36px;
            color: var(--primary-color);
            left: -80px;
            width: 60px;
            height: 60px;
            line-height: 60px;
            text-align: center;
            display: inline-block;
            background-color: var(--hover-color);
            position: absolute;
        }

        @media screen and (max-width: 1320px) {
            .owl-carousel .owl-nav {
                display: none !important;
            }
        }
    </style>
@endPushOnce
<script src="{{ asset('js/owl/owl.carousel.min.js') }}"></script>
@php
    $settings = loadJson('carousel');
    $config = $settings[$name] ?? [];

@endphp

<script>

    $(function(){
 $("#" + @js($id)).owlCarousel($.extend(@json($settings['default']),
        @json($config)));
    })

</script>
