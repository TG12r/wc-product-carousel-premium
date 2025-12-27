jQuery(document).ready(function ($) {
    $('.wpc-swiper').each(function () {
        var $el = $(this);
        var columns = $el.data('columns');

        // Parse columns to integer, default to 4
        columns = parseInt(columns) || 4;

        new Swiper($el[0], {
            slidesPerView: 1, // Mobile default
            spaceBetween: 20,
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            pagination: {
                el: $el.find('.swiper-pagination')[0],
                clickable: true,
            },
            navigation: {
                nextEl: $el.find('.swiper-button-next')[0],
                prevEl: $el.find('.swiper-button-prev')[0],
            },
            breakpoints: {
                576: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 3,
                    spaceBetween: 25,
                },
                1024: {
                    slidesPerView: columns,
                    spaceBetween: 30,
                },
            }
        });
    });
});
