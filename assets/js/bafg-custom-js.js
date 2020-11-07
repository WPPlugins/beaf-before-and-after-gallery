;(function ($) {

    'use strict';

    jQuery(".bafg-twentytwenty-container").each(function () {

        jQuery(this).twentytwenty({
            orientation: jQuery(this).attr('bafg-orientation'),
        });
    });
    jQuery(window).load(function () {
        jQuery(document).resize();
    });
        
})(jQuery);
