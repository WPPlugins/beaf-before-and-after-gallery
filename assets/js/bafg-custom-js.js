(function ($) {

    'use strict';

    jQuery(".bafg-twentytwenty-container").each(function () {

        jQuery(this).twentytwenty({
            orientation: jQuery(this).attr('bafg-orientation'),
        });
    });

})(jQuery);
