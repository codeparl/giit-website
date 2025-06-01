@props(['data'])
<header>
    <h2 class="heading text-white text-3xl text-center">{{ $data['title'] }}</h2>
</header>
<form action="" method="post" class=" w-full mx-auto   p-4">
    <div class="flex flex-col space-y-4 ">
@foreach ($data['fields'] as $field)
    <x-control :data="$field" />
@endforeach
</div>
<div class="my-2">
    <button class="bg-orange-300 transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2 ">Send Message</button>
</div>
</form>
