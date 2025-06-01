@props(['image'=>'',
'title'=>basename(request()->path()),
'page'=>'',
'text'=>''])
@php
if($page){
    $data  =  loadJson('pages/'.$page);
    $text =$data['header']['text'] ?? $text;
    $image = $data['header']['image'] ?? $image;
    $title = $data['header']['title'] ?? $title;
}
if(!$image)
$image = $siteData['page']['default_image'];
@endphp

<section style="background-image: url({{ asset('images/'.$image) }})"
id="page_header" class="h-[40vh] overlay text-white ">
    <div class="underlay flex flex-col justify-center w-full h-full">
    <header class="text-center w-full">
        <h1 class="heading font-notobold text-4xl text-white">{{ $title }}</h1>
    </header>
    @if ($text)
      <article class="text-white w-full flex flex-col items-center justify-center">
        <p class="prose font-notoligter text-2xl text-white text-center" >
            {{ $text }}
        </p>
    </article>
    @endif

</div>
</section>
<x-breadcrumb />
  @section('title')
     {{ $title }}
   @endsection
