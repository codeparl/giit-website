<div class="min-h-screen  p-3 flex flex-col sm:justify-center items-center pt-6 sm:pt-0 ">
    <div>
        {{ $logo }}
    </div>

    <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-xl overflow-hidden sm:rounded-lg">
        {{ $slot }}
    </div>
    <div class="text-center  my-10">
        <ul class="inline-flex  m-auto justify-content-center px-1   text-center">
            <li class="list-inline-item mr-1"><a class="underline" href="{{route('terms')}}">Terms of Use
                </a> | </li>
            <li class="list-inline-item mr-1"><a class="underline" href="{{route('privacy')}}">Cookies
                    &amp; Privacy Policy </a> </li>
        </ul>
        <p class="text-center lead  p-0">

            <span>&copy; </span>
            <?php echo date("Y") ?> {{config('app.name')}} -
            All Rights Reserved. | <span>Powered by
                <a target="_blank" class="no-underline text-orange-600 text-sm" href="{{config('app.vendor_url')}}"> {{ config('app.vendor') }}</a></span>
        </p>
    </div>
</div>
