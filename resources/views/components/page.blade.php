@props([
    'title' => '',
    'full' => false,
    'banner' => true,
    'imgPath' => false,
    'bcss' => '',
    'image' => 'School-Girls.jpg',
    'pageTitle' => $title,
    'description' => $title,
])
@extends('layouts.app')

@section('title')
    {{ $title }}
@endsection

@section('meta')
    @php
        $img = $image;
        if ($imgPath == false) {
            $img = 'images/' . $image;
        }
    @endphp
    {!! $og->addMeta('url', route(Route::currentRouteName())) !!}
    {!! $og->addMeta('robots', 'index , follow') !!}
    {!! $og->addMeta('description', $description) !!}
    {!! $og->addMeta(
        'keywords',
        $title . ' , Secondary school,Kyaddondo Secondary School, Kampala Schools, Uganda secondary schools, schools in uganda',
    ) !!}
    {!! $og->addDescription($description) !!}
    {!! $og->addTitle($title) !!}
    {!! $og->addUrl(route(Route::currentRouteName())) !!}
    {!! $og->addImage(asset($img)) !!}
    {!! $og->addImageSize() !!}
@endsection

@section('content')
    @if ($banner)
        <x-banner :image="$image" :imgPath="$imgPath" :css="$bcss" :page-title="$pageTitle" />
        <x-breadcrumb />
    @endif
    @php
        $w = $full ? '' : ' xl:max-w-[1280px] ';
    @endphp
    <div {{ $attributes->merge(['class' => 'my-[20px] w-full mx-auto px-2 ml:px-10  ' . $w]) }} id="page-content">
        {{ $slot }}
    </div>
@endsection
