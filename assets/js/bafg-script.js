"use strict";

function bafgCopyShortcode() {
    var copyText = document.getElementById("bafg_display_shortcode");
    
    if(copyText.value != ''){
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        document.execCommand("copy");

        var elem = document.getElementById("bafg_copy");
        elem.style.right = '0px';

        var time = 0;
        var id = setInterval(copyAlert, 10);

        function copyAlert() {
            if (time == 200) {
                clearInterval(id);
                elem.style.display = 'none';
            } else {
                time++;
                elem.style.display = 'block';
            }
        }
    }
    
}
