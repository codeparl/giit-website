
<a href="#" @click.prevent="" class=" flex flex-col hover-zoom shadow-lg w-[320px]   border p-4">
    <div style="background-image: url({{ $staff->photo }})"
    class=" h-[300px]  w-full bg-top">

    </div>
    <div>
        <h3 class="heading text-lg">{{ $staff->fullname }}</h3>
        <h4 class="px-2">{{ $staff->position }}</h4>
    </div>

</a>
