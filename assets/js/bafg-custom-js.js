;(function ($) {

    'use strict';

    jQuery(".bafg-twentytwenty-wrapper").each(function () {

        jQuery(this).twentytwenty({
            orientation: jQuery('.bafg-twentytwenty-container',this).attr('bafg-orientation'),
        });
    });
    jQuery(window).load(function () {
        jQuery(document).resize();
    });
        
})(jQuery);
