@props(['message'=>'','success'=>true,'title'=>'', 'url'=>'','model'=>''])
<div class="site-toast  z-[1000000000000000] transition-all translate-x-[150%]  invisible duration-500 success-message   fixed  z-[11] max-w-full w-[310px] md:w-[410px]  md:max-w-[410px] right-0 top-[4px]">
    <div class="msg-wraper border-2 p-2 relative border-{{$success ? 'teal' :'red'}}-600   bg-{{ $success ? 'teal' :'red'}}-100 text-{{ $success ? 'teal' :'red'}}-900  rounded-lg px-1 py-3 shadow-md" role="alert">
       <button class="absolute toast-close right-[5px] top-[5px]"> <i class="fas fa-times   "></i> </button>
        <div class="flex items-center flex-wrap my-4 mx-2">
          <div class="p-0 w-[10%] ">
          </div>
           <div class="prose w-[100%] text-center max-w-[100%]">
            <p class="font-bold !text-lg toast-title"> {{$title }}</p>
            <p class="!text-base toast-text px-3 ">
                {{ $message }}
            </p>
           </div>

        </div>
      </div>
   </div>
