jQuery(document).ready(function ($) {
    const $header = $('.turbo-header-template.ta-header-scroll-animation');
    if (!$header.length) return;

    let lastScrollTop = 0;

    $(window).on('scroll', function () {
        const scrollTop = $(this).scrollTop();

        if (scrollTop > lastScrollTop && scrollTop > 200) {
            // Scroll down → hide header
            $header.removeClass('ta-header-show').addClass('ta-header-hide');
        } else if (scrollTop < lastScrollTop && scrollTop > 80) {
            // Scroll up → show header
            $header.removeClass('ta-header-hide').addClass('ta-header-show');
        }

        lastScrollTop = scrollTop;
    });

    
});
