@php
    $image  =  fileExists(public_path('images/'.$staff['image'])) ? $staff['image']  : 'phd/photo.jpg';
@endphp
<a href="#" @click.prevent="" class=" flex flex-col hover-zoom shadow-lg w-[320px]   border p-4">
    <div style="background-image: url({{ asset('images/'.$image) }})"
    class=" h-[300px]  w-full bg-top">

    </div>
    <div>
        <h3 class="heading text-lg">{{ $staff['name'] }}</h3>
        <h4 class="px-2">{{ $staff['title'] }}</h4>
    </div>

</a>
