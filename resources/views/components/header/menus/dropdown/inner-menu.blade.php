@props(['menu','index'=>0])
<section class="block px-5 {{ $index == -1 ? ' border-r-0 ' :'border-r ' }} border-r-giit-600">
<h3 class="heading text-gray-600 text-base !p-0">{{ $menu['label'] }}</h3>
<ul class="relative">
    @foreach ($menu['menu'] as $sub)
    <li class="py-0">
     <a class="text-giit-800 hover:underline" href="{{ route($sub['name']) }}">{{ $sub['label'] }}</a>
    </li>
    @endforeach
</ul>
</section>
