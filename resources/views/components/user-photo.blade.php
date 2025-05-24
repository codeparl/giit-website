@auth
@if(auth()->user()->avatar != null)
    <img {{ $attributes->merge(['class'=>'align-middle']) }} src="{{ auth()->user()->avatar }}" alt="User name ">
       @else
       <img {{ $attributes->merge(['class'=>'align-middle']) }} src="{{ asset('images/user-placeholder.png') }}" alt="User name ">
    @endif
@endauth
