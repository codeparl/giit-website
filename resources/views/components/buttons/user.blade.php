<a id="user-menu" @click.stop="showAuthMenu = !showAuthMenu" href="javascript:" class="leading-[40px] h-[40px] block px-2">
    <x-user-photo class="w-[30px] mid] rounded-full h-[30px] inline-block" />
    <span class="inline-block  relative top-0 ml-[4px]"> <i class="fas fa-caret-down fa-sm  "></i> </span>
</a>
<div id="user-buttons" @click.stop="" x-show="showAuthMenu" class="absolute transition-all border-gray-300/70 duration-500 rounded-lg ease-in-out top-[50px] z-[8001] py-2 px-0 shadow-lg right-[5px] bg-white  w-[300px] min-h-[200px] border-2 ">
    <!-- user photo, name and email -->
    <div class=" flex justify-center items-center py-2 border-b-2 px-3">
        <div class="w-[30%]">
            <x-user-photo class="w-[60px] rounded-full border-2  h-[60px] inline-block" />
        </div>
        <div class="flex flex-col w-[70%] text-sm">
        <span class="block">{{ auth()->user()->name }}</span>
        </div>

    </div>

    @php
    $menu = [
        'profile' => ['url' => 'me', 'icon' => 'user'],
        'home' => ['url' => '/', 'icon' => 'house'],
        'logout' => ['url' => 'logout', 'icon' => 'power-off'],
    ];
@endphp
<ul class=" px-3">
    <li class="my-1">
        @foreach ($menu as $name => $item)
            @if ($name == 'logout')
                <a onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="block uppercase hover:bg-red-500/40 p-2 font-bold text-center my-2 bg-red-500 text-white rounded-md" href="{{ url($item['url']) }}">
                    <i class="fas fa-{{ $item['icon'] }} fa-sm  "></i> {{ $name }}</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            @else
                <a class="block hover:bg-gray-100 capitalize font-bold my-2 p-2" href="{{ url($item['url']) }}"> <i
                        class="fas fa-{{ $item['icon'] }} fa-sm  "></i> {{ $name }}</a>
            @endif
        @endforeach
    </li>
</ul>

</div>
