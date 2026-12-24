/*
 * Google Analytics 4 (gtag) and Google Tag Manager, production only (see app/partials/header.php).
 * The IDs come from the script tag's data-ga and data-gtm attributes (config/config.php "analytics").
 * In a file rather than inline so the Content-Security-Policy can keep blocking inline scripts.
 */
(function () {
    'use strict';
    var script = document.currentScript;
    var ga = script ? script.getAttribute('data-ga') : '';
    var gtm = script ? script.getAttribute('data-gtm') : '';

    window.dataLayer = window.dataLayer || [];
    function gtag() { window.dataLayer.push(arguments); }
    window.gtag = gtag;

    if (ga) {
        gtag('js', new Date());
        gtag('config', ga);
    }

    if (gtm) {
        window.dataLayer.push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
        var tag = document.createElement('script');
        tag.async = true;
        tag.src = 'https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent(gtm);
        var first = document.getElementsByTagName('script')[0];
        first.parentNode.insertBefore(tag, first);
    }
})();
