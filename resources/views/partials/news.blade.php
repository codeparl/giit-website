@php

    $newsList =[
       (object)[ 'title'=>'End of semester one',
       'summary'=>'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Minima, aliquid? Dolores blanditiis, nobis magni, quos mollitia, sed accusantium suscipit quod quae eaque saepe possimus amet prov Nemo, nisi?',
       'image'=>'Library1.jpg',
        'url'=>'#'],
       (object)[ 'title'=>'Welcome to global sports',
       'summary'=>'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Minima, aliquid? Dolores blanditiis, nobis magni, quos mollitia, sed accusantium suscipit quod quae eaque saepe possimus amet prov Nemo, nisi?',
       'image'=>'comp.jpg',
       'url'=>'#'],
       (object)[ 'title'=>'UVTAB assessment Begining',
       'summary'=>'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Minima, aliquid? Dolores blanditiis, nobis magni, quos mollitia, sed accusantium suscipit quod quae eaque saepe possimus amet prov Nemo, nisi?',
       'image'=>'grad-1.jpg',
       'url'=>'#'],
       (object)[ 'title'=>'End of year staff party',
       'summary'=>'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Minima, aliquid? Dolores blanditiis, nobis magni, quos mollitia, sed accusantium suscipit quod quae eaque saepe possimus amet prov Nemo, nisi?',
       'image'=>'computer-lab.jpg',
       'url'=>'#']
    ];
@endphp
<div

class="p-0 bg-giit/35 relative
" >

    <div class="text-giit w-full pt-20 mx-auto  my-0 text-center relative ">
        <h6 class=" font-notolight uppercase wow fadeInUp text-lg lg:text-3xl">Featured News</h6>
        <h2 class="heading  font-notobold text-3xl lg:text-5xl wow fadeInUp">What’s Happening at
           <strong class="text-[#DA9347] normal-case">{{ _(config('app.name')) }}</strong> </h2>
    </div>
    <x-slideshow :options="['slidesToShow'=>3,'slidesToScroll'=>3,'arrows'=>true,'dots'=>false,
    'responsive'=>[
        [
            'breakpoint'=>1024,
            'settings'=>[
                'slidesToShow'=>2,
                'slidesToScroll'=>1]
    ],
      [
            'breakpoint'=>768,
            'settings'=>[
                'slidesToShow'=>1,
                'slidesToScroll'=>1]
        ]
    ]
    ]"
        class="flex !justify-center py-10 w-full mx-auto lg:w-[75%] items-start "
         id="news_slide">

@foreach ($newsList as $item )
            <x-news :title="$item->title" :date="'04/05/2025'" :text="$item->summary"
                  :url="'school-life/news/'._h($item->title)"
                  class="!w-[95%] lg:!mx-4"
                :image="$item->image" />
            @endforeach
</x-slideshow>
</div>


