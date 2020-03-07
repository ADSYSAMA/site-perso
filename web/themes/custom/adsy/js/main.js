(function ($, Drupal) {
    Drupal.behaviors.main = {
        attach: function (context, settings) {

            //@todo Séparer les swipers par id

            var swiper = new Swiper('.swiper-container', {
                slidesPerView: 1,
                pagination: {
                    el: '.swiper-pagination',
                    dynamicBullets: true,
                },
                loop: true,
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
            });
        }
    };
})(jQuery, Drupal);