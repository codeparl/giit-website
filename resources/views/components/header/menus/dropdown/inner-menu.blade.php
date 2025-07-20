@props(['menu','index'=>0])
<section class="block px-2 lg:px-5 {{ $index == -1 ? ' border-r-0 ' :'lg:border-r ' }} border-r-gray-500">
<h3 class="heading text-gray-600 text-base px-0 py-1 lg:!p-0">{{ $menu['label'] }}</h3>
<ul class="relative">
    @foreach ($menu['menu'] as $sub)
    <li class="py-0">
     <a class="text-giit-800 hover:underline" href="{{ $sub['dynamic'] ?? false ? $sub['url'] ?? '#' : route($sub['name'])  }}">{{ $sub['label'] }}</a>
    </li>
    @endforeach
</ul>
</section>
