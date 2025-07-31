@props(['image'=>null,
'title'=>str_replace('-', ' ',  basename(request()->path())),
'page'=>'',
'text'=>''])
@php

if ($page) {
    $data = loadJson('pages/' . $page);

    $text = $data['header']['text'] ?? $text;
    $title = $data['header']['title'] ?? $title;

    if ($image === null) {
        $image = $data['header']['image'] ?? null;
    }
}

// Use fallback if no image yet
$image = $image ?? $siteData['page']['default_image'] ?? 'no-image.png';

// Final image link: if full URL, use as is; else treat as local asset
$imageLink = filter_var($image, FILTER_VALIDATE_URL) ? $image : asset('images/' . $image);
@endphp

<section style="background-image: url({{ $imageLink  }})"
id="page_header" class="h-[40vh] overlay bg-center bg-cover bg-no-repeat text-white ">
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
<div class="w-full bg-giit mx-auto p-0 h-4 mb-3"></div>
</section>
<div class="mt-4"><x-breadcrumb /></div>
  @section('title')
     {{ $title }} - {{ config('app.name') }}
   @endsection
