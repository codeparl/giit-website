
@include('pages.before-footer')
<footer class="min-h-[150px] bg-gray-800 w-full">

    <x-footer-menu  :menu="loadJson('footer-menu')" />

<div class="flex flex-col w-full justify-center mx-auto my-3  text-white/50 pt-7 items-center  ">
    <x-application-logo place="footer" />
    <x-social-buttons />
</div>

<x-backtotop />

<x-footer-copyright />

</footer>
