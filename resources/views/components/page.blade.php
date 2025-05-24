@props(['page'=>''])
<x-app-layout>
<x-page-header :page="$page" />
<div class="page-wrapper ">
    {{ $slot }}
</div>
</x-app-layout>
