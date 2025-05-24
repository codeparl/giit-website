@props(['action'=>'Please wait...'])
<div id="site-preloader" {{ $attributes->merge(['class'=>"fixed z-[80] bg-[#F3F5F6]/80  top-0 flex flex-col items-center justify-center left-0 right-0 bottom-0"]) }} >

    <div class="loadingio-spinner-dual-ball-8z5o7zgwl2e"><div class="ldio-z0nv70qans">
        <div></div><div></div><div></div>
        </div></div>
        <span class="text-4xl text-badge1 font-BebasNeueBold">{{ $action }}</span>

   @push('head-css')
   <style type="text/css">
    @keyframes ldio-z0nv70qans-o {
        0%    { opacity: 1; transform: translate(0 0) }
       49.99% { opacity: 1; transform: translate(40px,0) }
       50%    { opacity: 0; transform: translate(40px,0) }
      100%    { opacity: 0; transform: translate(0,0) }
    }
    @keyframes ldio-z0nv70qans {
        0% { transform: translate(0,0) }
       50% { transform: translate(40px,0) }
      100% { transform: translate(0,0) }
    }
    .ldio-z0nv70qans div {
      position: absolute;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      top: 30px;
      left: 10px;
    }
    .ldio-z0nv70qans div:nth-child(1) {
      background: #df1317;
      animation: ldio-z0nv70qans 1s linear infinite;
      animation-delay: -0.5s;
    }
    .ldio-z0nv70qans div:nth-child(2) {
      background: #183061;
      animation: ldio-z0nv70qans 1s linear infinite;
      animation-delay: 0s;
    }
    .ldio-z0nv70qans div:nth-child(3) {
      background: #df1317;
      animation: ldio-z0nv70qans-o 1s linear infinite;
      animation-delay: -0.5s;
    }
    .loadingio-spinner-dual-ball-8z5o7zgwl2e {
      width: 98px;
      height: 98px;
      display: inline-block;
      overflow: hidden;
      background: #f1f2f3;
    }
    .ldio-z0nv70qans {
      width: 100%;
      height: 100%;
      position: relative;
      transform: translateZ(0) scale(0.98);
      backface-visibility: hidden;
      transform-origin: 0 0; /* see note above */
    }
    .ldio-z0nv70qans div { box-sizing: content-box; }

    </style>
   @endpush
</div>

