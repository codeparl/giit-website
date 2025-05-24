@pushOnce('footer.js.accordion')
     <script src="js/accordion.min.js"></script>
@endPushOnce
@pushOnce('head.styles.accordion')
    <link rel="stylesheet" href="js/accordion.min.css">
@endPushOnce
@props(['id' ])
<div  {{ $attributes->merge(['class'=>"ui styled  accordion w-full ".$id]) }}>
 {{ $slot }}
</div>


<script>

$(function(){
  var   $accordion =   $(@js('.accordion.'.$id))
  $accordion.accordion({

        onOpen:function(){
                     $(this).trigger('opening')
                    $accordion.find('div.title .m-icon i.fas').removeClass('fa-angle-up').addClass('fa-angle-down')
                    $accordion = $(this).closest('.accordion');
                    if($accordion.find('div.content.active, .title.active').length > 0){
                        $accordion.find('div.title.active .m-icon i.fas').toggleClass('fa-angle-down fa-angle-up');
                    }else{
                        $accordion.find('div.title .m-icon i.fas').removeClass('fa-angle-up').addClass('fa-angle-down')

                    }
                },
                onClose:function(){
                    $accordion = $(this).closest('.accordion');
                    if($(@js('.accordion.'.$id)).find('.content.active, .title.active').length > 0){
                        $accordion.find('div.title.active .m-icon i.fas').toggleClass('fa-angle-down fa-angle-up')

                    }else{
                        $accordion.find('div.title .m-icon i.fas').removeClass('fa-angle-up').addClass('fa-angle-down')

                    }
                }
    });
})
</script>
