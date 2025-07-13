@props(['page'=>'','image'=>null, 'header'=>true])
<x-app-layout>
    @if ($header)
        <x-page-header :page="$page" :image="$image" />
        @else
        <div class="mt-4"><x-breadcrumb /></div>
          @section('title')
          {{ str_replace('-', ' ',  basename(request()->path())) }} - {{ config('app.name') }}
   @endsection

    @endif

<div class="page-wrapper px-3 md:p-0">
    {{ $slot }}
</div>
</x-app-layout>
