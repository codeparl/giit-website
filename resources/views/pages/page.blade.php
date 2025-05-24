<x-app-layout>
      @section('title')
     {{ Str::title(basename(request()->path())) }}
   @endsection
   <x-page-header  />
<div class="page-wrapper min-h-[300px]">
 General page
</div>

</x-app-layout>
