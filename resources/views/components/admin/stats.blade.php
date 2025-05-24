@props(['total'=>'','label'=>'','border'=>'border-badge1/80','css'=>''])
<div class=" w-[45%] {{ $css }} shadow-md md:shadow-none lg:w-[240px] border-solid {{ $border }} border rounded-lg lg:rounded-none lg:border-[0]  lg:!border-r-2 border-gray-300 p-3 m-1 xxl:p-5 flex-col sm:flex-row flex justify-between items-center ">
    <div class="icon ml-7">
       {{ $icon }}
    </div>

    <div class="stat  ">
        <span class="block text-gray-500 text-3xl font-bold text-center">{{ $total }}</span>
        <label class=" text-center text-gray-500 text-xl" > {{ $label }}</label>
        
    </div>

</div>