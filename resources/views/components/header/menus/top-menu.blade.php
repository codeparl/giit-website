@props(['top'])
<ul class="flex relative  justify-start space-x-2 w-full overflow-hidden">
    @foreach ($top as $items)
        <li class="relative group   px-2">
            <div class=" relative   ">
                <a class="transition-all duration-300 hover:text-giit-orange uppercase text-sm text-white block py-1 font-notolight " href="{{ route($items['name']) }}">{{ $items['label'] }}</a>
            </div>

        </li>
    @endforeach
</ul>
