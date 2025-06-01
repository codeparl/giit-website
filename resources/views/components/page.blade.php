@props(['page'=>''])
<x-app-layout>
<x-page-header :page="$page" />
<div class="page-wrapper px-3 md:p-0">
    {{ $slot }}
</div>
</x-app-layout>
