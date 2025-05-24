<div class="breadcrumb-wrapper  border-b px-4 border-badge1 max-w-[1280px] mx-auto py-3 ">
    @php
    $common = 'inline-flex items-center capitalize font-bold';
    $class = ' text-green-700 '.$common;
    $activeClass = "text-badge1 capitalize ".$common;
    $sep = '<i class="fas fa-angle-right fa-xs mx-2 text-green-700/50  "></i>';
    @endphp
    <ul class="breadcrumbs whitespace-nowrap max-w-full overflow-hidden  text-xs text-ellipsis  flex items-center  justify-start ">
        {!! breadCrumbs(null,null,'Home',$class,$activeClass,$sep ) !!}
    </ul>

</div>
