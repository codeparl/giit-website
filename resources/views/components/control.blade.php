@props(['data', 'options', 'css' => ['label' => 'text-white']])
<div class="flex flex-col w-full ">

    @php
        $required = $data['required'] ?? false ? 'required' : '';
    @endphp
    @isset($data['label'])
        <x-input-label for="{{ $data['name'] }}" class="{{ $css['label']  }} {{ $required ? 'required-input' : '' }} py-2 text-2xl">{{ $data['label'] }}</x-input-label>
    @endisset


    @switch($data['type'])
        @case('text')
        @case('email')
            <x-text-input id="{{ $data['name'] }}" :required="$required" x-model="form.{{ $data['name'] }}" :placeholder="$data['placeholder']" :name="$data['name']"
                :type="$data['type']" />
        @break

        @case('number')
            <x-text-input id="{{ $data['name'] }}" :required="$required" x-model="form.{{ $data['name'] }}" :placeholder="$data['placeholder']" :name="$data['name']"
                :type="$data['type']" max="{{ $data['max'] ?? 100000000 }}"  min="{{ $data['min'] ?? 1 }}" />
        @break

        @case('tel')
            <x-text-input id="{{ $data['name'] }}" :required="$required" x-model="form.{{ $data['name'] }}" :placeholder="$data['placeholder']" :name="$data['name']"
                :type="$data['type']" />
        @break

        @case('date')
            <x-text-input id="{{ $data['name'] }}" :required="$required" x-model="form.{{ $data['name'] }}" :placeholder="$data['placeholder'] ?? ''" :name="$data['name']"
                :type="$data['type']" />
        @break

        @case('textarea')
            @if (isset($data['editor']) && $data['editor'])
                <x-controls.quill-editor :data="$data" />
            @else
                <textarea id="{{ $data['name'] }}" @required($required) class="rounded-md" x-model="form.{{ $data['name'] }}" name="{{ $data['name'] }}"
                    placeholder="{{ $data['placeholder'] }}" rows="{{ $data['rows'] ?? 3 }}"></textarea>
            @endif
        @break

        @case('group')
            <div>

                <x-input-label class="{{ $css['label'] }} py-2 text-2xl">{{ $data['title'] }}</x-input-label>

                @foreach ($data['fields'] as $feild)
                    @switch($feild['type'])
                        @case('date')
                            @php
                                $required = $feild['required'] ?? false ? 'required' : '';
                            @endphp
                            <span class="inline-block px-2"> {{ $feild['label'] }}
                                <x-text-input :required="$required" x-model="form.{{ $feild['name'] }}" :placeholder="$feild['placeholder'] ?? ''"
                                    :name="$feild['name']" :type="$feild['type']" />
                            </span>
                        @break
                    @endswitch
                @endforeach
            </div>
        @break

        @case('file')
            @if ($data['mime'] == 'image')
                <x-controls.image :required="$required" name="{{ $data['name'] }}" />
            @else
                <div class=" border-2 p-3 border-gray-400 border-dashed  py-4">
                    <label for="{{ $data['name'] }}-file" class="ui purple button icon basic "> <i class="upload icon"></i> Add
                        File</label>
                    <input id="{{ $data['name'] }}-file" class="file-input   !ml-0 " type="file" @required($required)
                        x-ref="{{ $data['name'] }}" accept="{{ $data['mime'] }}" name="{{ $data['name'] }}">
                    <div class="block bg-orange-100 p-3 w-full my-3">
                        <h5>Supported file types: </h5>
                        @foreach (explode(',', $data['mime']) as $mime)
                            <label class="ui label mini basic ">{{ $mime }}</label>
                        @endforeach
                    </div>
                </div>
            @endif
        @break

        @case('checkbox')
            <div class="ui checkbox big ">
                <x-text-input id="{{ $data['name'] }}" :required="$required" type="checkbox"
                                    x-model="form.{{ $data['name'] }}" name="{{ $data['name'] }}" />
                <label class="">{{ $data['text'] ?? $data['label']  }}</label>
            </div>
        @break

        @case('radio')
            <div class="ui form">
                <div class="grouped fields">
                    @foreach ($data['items'] as $item)
                        <div class="field">
                            <div class="ui radio checkbox">
                                <x-text-input :required="$required" type="radio" value="{{ $item }}"
                                    x-model="form.{{ $data['name'] }}" name="{{ $data['name'] }}" />
                                <label class="cursor-pointer">{{ $item }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @break

        @case('select')
            @php
                if (count($data['options']) == 0) {
                    $data['options'] = $options[$data['name']] ?? [];
                }
            @endphp
            <select x-model="form.{{ $data['name'] }}"
            id="{{ $data['name'] }}" name="{{ $data['name'] }}" placeholder="{{ $data['placeholder'] }}"
                class="class' => 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                <option value="" > Choose</option>
                @foreach ($data['options'] as $name => $value)
                    @if (Arr::isAssoc($data['options']))
                        <option value="{{ $value }}">{{ $name }}</option>
                    @else
                        <option value="{{ $value }}">{{ $value }}</option>
                    @endif
                @endforeach
            </select>
        @break

        @default
    @endswitch



    @isset($data['error_message'])
        <div class="invalid-feedback">
            {{ $data['error_message'] }}
        </div>
    @endisset
</div>
