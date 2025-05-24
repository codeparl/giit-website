@props(['menu'=>false,'css'=>'uppercase'])
@if ($menu)
<div class="text-teal2 p-4 {{ $css }} text-base md:text-2xl  font-trade font-bold">
{{ $slot }}
</div>
    @else
    <div class="text-teal2 uppercase text-base md:text-2xl  font-trade font-bold">{{ $schoolStatus->currentStatus }} &mdash; {{ adminPath('portal') }}
        dashboard
    </div>
@endif

