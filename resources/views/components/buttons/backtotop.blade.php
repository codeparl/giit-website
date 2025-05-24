<a href="#top" id="back-to-top" class="fixed z-[999] bottom-[5px] right-[5px] block bg-orange-500 p-4   text-white "
    role="button">
    <i class="fas fa-chevron-up"></i></a>

@push('footer-js')
<script>
    $(window).scroll(function() {
        if ($(this).scrollTop() > 100) {
        $('#back-to-top').fadeIn();
        } else {
        $('#back-to-top').fadeOut();
        }

        });

        $('#back-to-top').on('click', function(event) {
        var $anchor = $(this);
        $('html, body').stop().animate({
        scrollTop: $($anchor.attr('href')).offset().top - 49
        }, 1000);
        event.preventDefault();
        });
</script>
@endpush
