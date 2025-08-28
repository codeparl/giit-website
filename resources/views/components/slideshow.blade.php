@props(['options'=>[],'id','class'=>''])
<div id="{{ $id }}" {{$attributes->merge(['class'=>$class])}}>
    {{ $slot }}
</div>

<script>

 $('#'+@js($id)).slick($.extend({
    infinite:true,
    lazyLoad:'ondemand',
    slidesToShow:1,
    slidesToScroll:1,
    dots:true,
    pauseOnHover:true,
    speed:300,
    adaptiveHeight:true,
    fade:false,
    arrows:false,
    centerMode:false,
    cssEase:'linear',
    autoplaySpeed:7000,
    responsive:[

       {
            breakpoint:768,
            settings:{
                slidesToShow:1,
                slidesToScroll:1,

            }

    }
    ]
    }, @json($options)))
</script>

@pushOnce('head.styles.slick')
<link rel="stylesheet" href="js/slick/slick.css">
<link rel="stylesheet" href="js/slick/slick-theme.css">
@endPushOnce
@pushOnce('head.js.slick')
<script src="js/slick/slick.min.js"></script>
@endPushOnce

