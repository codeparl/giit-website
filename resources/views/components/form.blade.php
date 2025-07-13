@props(['data', 'options'=>[], 'button'=>null, 'css'=>['title'=>'text-white','label'=>'']])

<header>
    <h2 class="heading {{ $css['title'] }}  text-3xl text-center">{{ $data['title'] }}</h2>
</header>
<form action="" @submit.prevent="submit" method="post" class=" w-full mx-auto   px-4">
    <div class="flex flex-col space-y-4 ">
@foreach ($data['fields'] as $field)
    <x-control :data="$field" :options="$options" :css="['label'=>$css['label']]" />
@endforeach
</div>
<div class="my-2">
    @if (!$button)
          <button class="bg-orange-300 transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2 ">
            {{ $data['button'] ?? 'Submit' }}
        </button>

    @else
{{ $button }}
    @endif
</div>
</form>
<script>
    $(function(){
        $('.checkbox').checkbox()
    })
</script>



