@php
    $currentPage = url()->full();
    $bgActive = '!border-0 ';
    $active = '!text-gray-100';
    if ($currentPage == url('/admin')) {
        $active = $bgActive . ' !text-white';
    }
@endphp
<a class=" flex   flex-col justify-center items-center  {{ $active }} !border-0  pt-2   hover:bg-[#47525e]/30 block   text-base  hover:!text-white "
    href="{{ url('/admin') }}">
    <i data-lucide="layout-dashboard"></i>
    <span class="m-item text-center">Dashboard</span>
</a>
<div class="ui text-white my-0 !px-0 w-full relative admin-menu accordion">
    @foreach ($menuLinks['menu'] as $group => $menu)
        @php
            $cPage = url('portals/admin/' . $dashboard . '/' . $post);
            $groupActive = '!text-[#b0bfce] active ';
            $actAccor = '';
            $actIcon = 'down';

            $postM = preg_replace('(\-+)', ' ', Str::title($post));

            if (isset($menu[$postM])) {
                $theurl = url($menu[$postM]['url']);
                if ($theurl == $cPage) {
                 $groupActive = $bgActive . ' !border-b !border-yellow-300/50 !text-white active active-group';
                    $actAccor = 'active';
                    $actIcon = 'up';
                }
            }
            $url = url($menuLinks['menu'][$group]['url']);

            if ($post == null && $url == url('portals/admin/' . $dashboard)) {
                $groupActive = $bgActive . ' !text-white  active active-group';
                $actAccor = 'active';
                $actIcon = 'up';
            }

            if ($cPage == url('portals/admin/') && $group == 'School Management') {
                $actAccor = 'active';
                $actIcon = 'up';
            }

        @endphp
{{-- render modules --}}
        @if ($menu['active'])
        <a onclick="return false" href="{{ $menu['url'] }}" title="{{ $group }}"
            class="title  flex flex-col justify-center items-center  whitespace-normal     border-gray-400   {{ $groupActive }}  {{ $actAccor }} !leading-[15px] group hover:bg-[#47525e]/30 block !px-1 !text-sm font-bold hover:!text-white after:clear-both after:block">
            <span class=" ">
               @if ($menu['svg'])
                   <i data-lucide="{{ $menu['icon'] }}"></i>
                   @else
                   <i class="fas {{ $menu['icon'] }} fa-md  "></i>

               @endif
            </span>
                <span class="m-item text-center"> {!! preg_replace('/\s+/','<br>',trim($group)) !!}</span>

        </a>
        @endif
        {{-- render sub-modules --}}
        @if ($menu['active'])
        <div class="content {{ $actAccor }} px-0">

            @if (is_array($menu))
                <ul>
                    @foreach ($menu as $name => $item)
                        @if (is_array($item))
                            @php
                                $activePage = '!text-gray-300 hover:!text-white';
                                if ($cPage == url($item['url'])) {
                                    $activePage = '!text-yellow-300 active-page  hover:!text-yellow-300 !bg-bloo-100 hover:border-white/50 border-white/50';
                                }
                            @endphp
                            @if ($item['active'])
                            <li class="my-2">

                                <a class=" border-gray-400 flex flex-col justify-center  items-center  whitespace-normal {{ $activePage }}  !text-sm space-y-0  group  hover:bg-bloo-100 block py-1     "
                                    href="{{ url($item['url']) }}" title="{{$name}}">
                                    @if ($item['svg'])
                                    <i data-lucide="{{ $item['icon']  }}"></i>
                                        @else
                                        <i title="{{ $name }}" class="fas {{ $item['icon'] }} fa-sm  "></i>

                                    @endif


                                    <span class="m-item text-center">{!! preg_replace('/\s+/','<br>',trim($name)) !!}</span>
                                </a>
                            </li>
                            @endif
                        @endif
                    @endforeach
                </ul>

            @endif
        </div>
        @endif
        @endforeach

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
        $('a.active-page ').find('svg')
        .addClass('!stroke-yellow-300')

        if($('a.active-page').length > 0)
        $('a.active-page')[0].scrollIntoView({behavior:'smooth'})


    })


</script>
