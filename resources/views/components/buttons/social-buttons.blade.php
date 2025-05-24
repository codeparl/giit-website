<div>
    @php
        $social  =  App\Models\SocialNetwork::orderBy('created_at','desc')->get();
    @endphp
    <ul {{$attributes->merge(['class'=>'inline-flex justify-center space-x-2'])}} >
        @forelse ( $social as $item )
        <li> <a class="mx-1" title="{{ $item->name }}" href="{{ $item->url }}"> <i class="fab {{ $item->icon }} fa-lg  "></i></a></li>
        @empty
        @endforelse

    </ul>
</div>
