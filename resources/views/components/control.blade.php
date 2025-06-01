@props([ 'data'])
<div class="flex flex-col w-full ">

    <x-input-label class="text-white py-2 text-2xl" >{{ $data['label'] }}</x-input-label>

        @php
           $required =   $data['required'] ? 'required' : '';
        @endphp
        @switch($data['type'])
            @case('text')
            @case('email')

                <x-text-input :placeholder="$data['placeholder']" :name="$data['name'] " :type="$data['type']" />
                @break
            @case('textarea')
                <textarea class="rounded-md" name="{{ $data['name'] }}"  placeholder="{{ $data['placeholder'] }}" rows="{{ $data['rows'] ?? 3 }}"></textarea>
                @break
            @default

        @endswitch



    <x-input-error :messages="[]" />
</div>
