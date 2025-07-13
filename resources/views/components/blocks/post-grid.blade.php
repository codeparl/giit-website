@props(['posts'])
<div class="flex flex-col md:flex-row py-3  flex-wrap justify-between w-full">
    @foreach ($posts as $post)
        <x-post :post="$post"  />
    @endforeach
</div>
