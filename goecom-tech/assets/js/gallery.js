/* GoEcom Tech — product gallery stability enhancement */
(function () {
    'use strict';
    var gallery = document.querySelector('.woocommerce-product-gallery');
    if (!gallery) return;
    var imgs = gallery.querySelectorAll('.flex-control-thumbs img, .woocommerce-product-gallery__image img');
    imgs.forEach(function (img) {
        img.setAttribute('decoding', 'async');
        if (!img.hasAttribute('loading')) img.setAttribute('loading', 'lazy');
        img.removeAttribute('height');
        img.style.maxWidth = '100%';
    });
}());
