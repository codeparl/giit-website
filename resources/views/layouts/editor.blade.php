
@php
   $files = File::allFiles(public_path('js/editor'));
   @endphp


   @foreach ($files as $file)
    <script src="{{ asset('js/editor/' . $file->getFilename()) }}"></script>
   @endforeach

