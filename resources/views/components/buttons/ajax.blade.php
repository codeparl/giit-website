@props(['attrs'=>[], 'id'=>null, 'text'=>null,'btn'=>'', 'icon'=>'','css'=>null,'msg'=>'Successful'])
@php
    if($css == null)
    $css = "ui  button   !my-2 md:my-auto  icon ";
if($id == null)
$id=Str::slug($text == null? $btn : $text)
@endphp
<button id="{{ $id }}"
@forelse ($attrs as $attr)
    {{ $attr }}
@empty

@endforelse


type="button"

{{ $attributes->merge(['class'=>$css.' ajax-button']) }}
>
<i class="fa-solid fa-sync  fa-spin hidden"></i>
@if (strlen(trim($icon)) > 0)
<i class="icon custon-icon  {{ $icon }} "></i>
@endif
<span class="text !text-sm">{{ $text ?? ''  }}  {{ $html ?? '' }} </span>
</button>
<div id="{{$id}}-popup" class="ui popup ">
    <p class="text-green-600 text-lg font-bold flex flex-col items-center justify-center">
        <svg class="text-green-600 success w-9 h-9" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" >
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
          </svg>
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-9 h-9 error  text-red-600">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
          </svg>

          <span class="ui  message">{{ $msg }}</span>
    </p>
</div>

<script>
    $(function(){

            $('#'+@js($id)).popup({
            popup: '#'+@js($id)+'-popup',
            on:'manual'
        })

        $('#'+@js($id))
        .on('ajax:start', function(){
            $('body').attr('data-preloader', false)
            $('#site-preloader').addClass('hidden')
            thisApp.silentRequest(true)
            $(this).find('i.fa-sync')
            .removeClass('hidden')
            $(this).find('.custon-icon')
            .toggleClass('!hidden')

            $(this).prop('disabled',true)
            $(this).popup('hide')
        }).on('ajax:stop', function(e, response){
            thisApp.silentRequest(false)
            $(this).find('.text').show()
            $('button.ajax-button').popup('hide')
            $('body').attr('data-preloader', true).removeClass('ajax-silent')

            $(this).find('i.fa-sync')
            .addClass('hidden')

            let message  = response.data.notification ? response.data.notification.title : @js( $msg) ;
            $(this).next().find('span').removeClass('text-red-600 negative ')
            .addClass('text-green-600 success')
            .html(message).end()
            .find('svg.error')
            .hide().end()
            .find('svg.success').show()

            $(this).popup('show')

            $(this)
            .prop('disabled',false)
            $(this).find('.custon-icon')
            .removeClass('!hidden')

            var $this =  $(this);
            setTimeout(function () {
                $this.popup('hide')
            }, 2000);

        }).on('click', function(){
            $(this).trigger('ajax:start')
            $(this).find('.text').hide()
        })

        $('html').on('ajax:error',function(e,error){
            thisApp.silentRequest(false)
          var button  =   $('#'+@js($id))
          button
            .prop('disabled',false)

            button.find('.text').show()
            button.next().find('span')
            .removeClass('text-green-600 success')
            .addClass('text-red-600 negative ')
            .html(error.response.data.message).end()
            .find('svg.success').hide().end()
            .find('svg.error').show()

            $('body').attr('data-preloader', true).removeClass('ajax-silent')
            button.find('i.fa-sync')
            .addClass('hidden')
            button.find('.custon-icon')
            .removeClass('!hidden')

            button.popup('show')
            setTimeout( function(){button.popup('hide')}, 2000);

        })
    })
</script>
