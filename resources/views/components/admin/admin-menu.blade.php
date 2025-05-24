@props(['portal' => '', 'menu' => [], 'post' => '','action'=>''])
@php
    $currentPage = url()->full();
    $bgActive = '!bg-teal2';
    $active = '!text-[#b0bfce]';
    $first = $portal !== 'control' ?'portals/' : '' ;
    $portal = $portal == 'control' ?'admin/' : $portal ;

    if ($currentPage == url($first.$portal)) {
        $active = $bgActive . ' !text-white';
    }


@endphp
<a class=" flex  flex-col justify-center items-center  {{ $active }} !border-0  pt-2   hover:bg-[#47525e]/30 block   text-base font-bold hover:!text-white "
    href="{{ url($first . $portal) }}">
    <i data-lucide="layout-dashboard"></i>
     <span class="m-item text-center">Dashboard</span>

</a>
<div class="ui text-white my-0 !px-0 w-full relative admin-menu accordion">
    @foreach ($menu as $group => $menuItem)
    @php
    $cPage  =  url($first.$portal.'/'.$post.'/'.$action);
    if($post == $action )
    $cPage  =  url($first.$portal.'/'.$post);
    $groupActive = '!text-[#b0bfce]';
    $actAccor =  '';
    $actIcon = 'down';

    $postM = preg_replace('(\-+)',' ',Str::title($post));

    if( (isset($menuItem[$postM]))){
      $theurl =   url($menuItem[$postM]['url']);
      if( $theurl == $cPage   ){
        $groupActive = $bgActive.' !text-white';
        $actAccor = 'active';
        $actIcon = 'up';

      }


    }
 $url  = url($menuItem['url']);

    if($post  ==  null && $url == url($first.$portal) ){
        $groupActive = $bgActive.' !text-white';
        $actAccor = 'active';
        $actIcon = 'up';

    }

    if($post  ==  $action  ){
        $groupActive = $bgActive.' !text-white';
        $actAccor = 'active';
        $actIcon = 'up';

    }

        @endphp

        <div class="content {{ $actAccor }} px-0">


                <ul>
                    @foreach ($menuItem['actions'] as  $item)

                            @php
                                $activePage = '!text-gray-300 hover:!text-white';
                                if ($cPage == url($item['url'])) {
                                    $activePage = 'active-page hover:!text-yellow-300 !text-yellow-300 !bg-bloo-100 hover:border-white/50 border-white/50';
                                }
                            @endphp
                            @can($item['can'])

                            <li class="my-2">

                                <a title="{{ $item['text'] }}" class="flex flex-col justify-center  items-center  whitespace-normal {{ $activePage }}  !text-sm space-y-0  group border-0  border-r-0  border-transparent hover:border-transparent hover:bg-bloo-100 block py-1    hover:!text-white"
                                    href="{{ url($item['url']) }}">
                                    @if ($item['svg'])
                                    <i  data-lucide="{{ $item['icon'] }}"></i>
                                    @else
                                    <i class="fas {{ $item['icon'] }} fa-md  mr-[4px]"></i>

                                @endif

                                    <span class="m-item text-center">{!! preg_replace('/\s+/','<br>',trim($item['text'])) !!}</span>
                                </a>
                            </li>

                            @endcan

                    @endforeach
                </ul>

        </div>
    @endforeach
    {{-- @include('pages.portals.admin.manual-menu',['cPage'=>$cPage]) --}}
</div>

<script>
    $(function() {
        var $accordion = $('.admin-menu.accordion');
        $accordion.accordion({
            onOpen: function() {
                $accordion.find('a.title .m-icon i.icon').removeClass('up').addClass('down')
                $accordion = $(this).closest('.accordion');
                if ($('.admin-menu.accordion').find('.content.active, .title.active').length > 0) {
                    $accordion.find('a.title.active .m-icon i.icon').toggleClass('down up');

                } else {
                    $accordion.find('a.title .m-icon i.icon').removeClass('up').addClass('down')

                }
            },
            onClose: function() {
                $accordion = $(this).closest('.accordion');
                if ($('.admin-menu.accordion').find('.content.active, .title.active').length > 0) {
                    $accordion.find('a.title.active .m-icon i.icon').toggleClass('down up')

                } else {
                    $accordion.find('a.title .m-icon i.icon').removeClass('up').addClass('down')

                }
            }
        });
        $('a.active-page  ').find('svg')
        .addClass('!stroke-yellow-300')
        if($('a.active-page').length > 0)
        $('a.active-page')[0].scrollIntoView({behavior:'smooth'})

    })
</script>
