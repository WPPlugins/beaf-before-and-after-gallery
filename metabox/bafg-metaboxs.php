<?php
// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit();
}

function bafg_admin_scripts() {
    wp_enqueue_script('media-upload');
    wp_enqueue_script('thickbox');
}

function bafg_admin_styles() {
    wp_enqueue_style('thickbox');
}
add_action('admin_print_scripts', 'bafg_admin_scripts');
add_action('admin_print_styles', 'bafg_admin_styles');


add_action( 'admin_enqueue_scripts', 'bafg_enqueue_color_ficker');
if ( ! function_exists( 'bafg_enqueue_color_ficker' ) ){
    function bafg_enqueue_color_ficker($hook) {
        wp_enqueue_media();
        wp_enqueue_style( 'wp-color-picker' );
        wp_enqueue_script( 'wp-color-picker' );
    }
}

//Register Meta box
add_action('add_meta_boxes', function (){
 
    add_meta_box('bafg-metabox','Before after content','bafg_metabox_callback','bafg','normal','high');
    add_meta_box('bafg_shortcode_metabox','Shortcode','bafg_shortcode_callback','bafg','side','high');
});

//Metabox content
if( !function_exists('bafg_metabox_callback') ){
function bafg_metabox_callback($post){
    ob_start();
?>
<div class="bafg-tab">
    <a class="bafg-tablinks active" onclick="bafg_option_tab(event, 'bafg_gallery_content')"><?php echo esc_html__('Content','bafg'); ?></a>
    <a class="bafg-tablinks" onclick="bafg_option_tab(event, 'bafg_gallery_options')"><?php echo esc_html__('Options','bafg'); ?></a>
    <a class="bafg-tablinks" onclick="bafg_option_tab(event, 'bafg_gallery_style')"><?php echo esc_html__('Style','bafg'); ?></a>
</div>

<div id="bafg_gallery_content" class="bafg-tabcontent" style="display: block;">
    <table class="bafg-option-table">
        <?php
            // Noncename needed to verify where the data originated
            wp_nonce_field( 'bafg_meta_box_nonce', 'bafg_meta_box_noncename' );
        ?>
        <tr>
            <td class="bafg-option-label">
                <p><label for="bafg_before_after_method">Before After Method</label></p>
            </td>
            <td class="bafg-option-content">
                <ul>
                    <li><input type="radio" class="" name="bafg_before_after_method" id="bafg_before_after_method1" value="method_1" checked="checked"> <label for="bafg_before_after_method1">Method 1 (Using 2 images)</label></li>
                    <li><input type="radio" class="" name="bafg_before_after_method" id="bafg_before_after_method2" value="method_2"> <label for="bafg_before_after_method2">Method 2 (Using 1 image) <div class="bafg-tooltip"><span>?</span>
                                <div class="bafg-tooltip-info">Pro feature! <br>You can make a slider using one image with an effect.</div>
                            </div></label></li>
                </ul>
                <p>Choose a method to make a before after slider using a single image or 2 images.</p>
            </td>
        </tr>
        <tr class="bafg-row-before-image">
            <td class="bafg-option-label">
                <p><label><?php echo esc_html__('Before image','bafg'); ?></label></p>
            </td>
            <td class="bafg-option-content">
                <input type="text" name="bafg_before_image" id="bafg_before_image" size="50" value="<?php echo esc_url(get_post_meta( $post->ID, 'bafg_before_image', true )); ?>" />
                <input class="bafg_button" id="bafg_before_image_upload" type="button" value="Add or Upload Image">
                <img id="bafg_before_image_thumbnail" src="<?php echo esc_url(get_post_meta( $post->ID, 'bafg_before_image', true )); ?>">
            </td>
        </tr>
        <tr class="bafg-row-after-image">
            <td class="bafg-option-label"><label for="bafg_before_after_method"><?php echo esc_html__('After image','bafg'); ?></label></td>
            <td class="bafg-option-content">
                <input type="text" name="bafg_after_image" id="bafg_after_image" size="50" value="<?php echo esc_url(get_post_meta( $post->ID, 'bafg_after_image', true )); ?>" />
                <input class="bafg_button" id="bafg_after_image_upload" type="button" value="Add or Upload Image">
                <img id="bafg_after_image_thumbnail" src="<?php echo esc_url(get_post_meta( $post->ID, 'bafg_after_image', true )); ?>">
            </td>
        </tr>
        <tr class="bafg-row-before-after-image" style="display: none">
            <td class="bafg-option-label"><label>Before after image <div class="bafg-tooltip"><span>?</span>
                        <div class="bafg-tooltip-info">Pro feature!</div>
                    </div></label></td>
            <td class="bafg-option-content">
                <input type="text" name="bafg_before_after_image" id="bafg_before_after_image" size="50" disabled />
                <input class="bafg_button" id="bafg_before_after_image_upload" type="button" value="Add or Upload Image">
                <input type="hidden" name="img_txt_id" id="img_txt_id" value="" />
            </td>
        </tr>

        <tr class="bafg_filter_style" style="display: none">
            <td class="bafg-option-label"><label for="bafg_filter_style">Select Filter Effect <div class="bafg-tooltip"><span>?</span>
                        <div class="bafg-tooltip-info">Pro feature! <br>If you use one image to make a slider, then you can use an effect.</div>
                    </div></label></td>
            <td class="bafg-option-content">
                <ul>
                    <li><input type="radio" name="bafg_filter_style" id="bafg_filter_style1" value="none" disabled> <label for="bafg_filter_style1">None</label></li>

                    <li><input type="radio" name="bafg_filter_style" id="bafg_filter_style2" value="grayscale" disabled> <label for="bafg_filter_style2">Grayscale</label></li>

                    <li><input type="radio" name="bafg_filter_style" id="bafg_filter_style3" value="blur" disabled> <label for="bafg_filter_style3">Blur</label></li>

                    <li><input type="radio" name="bafg_filter_style" id="bafg_filter_style4" value="saturate" disabled> <label for="bafg_filter_style4">Saturate</label></li>

                    <li><input type="radio" name="bafg_filter_style" id="bafg_filter_style5" value="sepia" disabled> <label for="bafg_filter_style5">Sepia</label></li>
                </ul>
                <p>Select a filtering effect to use on the before or after image.</p>
            </td>
        </tr>

        <tr class="bafg_filter_apply" style="display: none">
            <td class="bafg-option-label"><label for="bafg_filter_apply">Apply filter for <div class="bafg-tooltip"><span>?</span>
                        <div class="bafg-tooltip-info">Pro feature!</div>
                    </div></label></td>
            <td class="bafg-option-content">
                <ul class="cmb2-radio-list cmb2-list">
                    <li><input type="radio" name="bafg_filter_apply" id="bafg_filter_apply1" value="none" disabled> <label for="bafg_filter_apply1">None</label></li>

                    <li><input type="radio" name="bafg_filter_apply" id="bafg_filter_apply2" value="apply_before" checked="checked" disabled> <label for="bafg_filter_apply2">Before Image</label></li>

                    <li><input type="radio" name="bafg_filter_apply" id="bafg_filter_apply3" value="apply_after" disabled> <label for="bafg_filter_apply3">After Image</label></li>
                </ul>
                <p>Filtering will applicable on selected image.</p>
            </td>
        </tr>

        <tr>
            <td class="bafg-option-label"><label><?php echo esc_html__('Orientation Style','bafg'); ?></label></td>
            <td class="bafg-option-content">
                <ul class="orientation-style">
                    <?php 
                    $orientation = trim(get_post_meta( $post->ID, 'bafg_image_styles', true )) != '' ? get_post_meta( $post->ID, 'bafg_image_styles', true ) : 'horizontal';
                    ?>
                    <li><input type="radio" name="bafg_image_styles" id="bafg_image_styles1" value="vertical" <?php checked( $orientation, 'vertical' ); ?>> <label for="bafg_image_styles1"><img src="<?php echo esc_url(plugin_dir_url( __FILE__ ).'../assets/image/v.jpg'); ?>" /></label></li>

                    <li><input type="radio" name="bafg_image_styles" id="bafg_image_styles2" value="horizontal" <?php checked( $orientation, 'horizontal' ); ?>> <label for="bafg_image_styles2"><img src="<?php echo esc_url(plugin_dir_url( __FILE__ ).'../assets/image/h.jpg'); ?>" /></label></li>
                </ul>
            </td>
        </tr>
    </table>
</div>

<div id="bafg_gallery_options" class="bafg-tabcontent">
    <table class="bafg-option-table">
        <tr>
            <td class="bafg-option-label"><label for="bafg_default_offset">Default Offset <div class="bafg-tooltip"><span>?</span>
                        <div class="bafg-tooltip-info">Pro feature!</div>
                    </div></label></td>
            <td class="bafg-option-content">
                <input type="text" class="regular-text" name="bafg_default_offset" id="bafg_default_offset" value="0.5" disabled>
                <p>How much of the before image is visible when the page loads. (ex: 0.7)</p>
            </td>
        </tr>
        <tr>
            <td class="bafg-option-label"><label for="bafg_before_label">Before Label <div class="bafg-tooltip"><span>?</span>
                        <div class="bafg-tooltip-info">Pro feature!</div>
                    </div></label></td>
            <td class="bafg-option-content">
                <input type="text" class="regular-text" name="bafg_before_label" id="bafg_before_label" value="Before" disabled>
                <p>Set a custom label for the title "Before".</p>
            </td>
        </tr>
        <tr>
            <td class="bafg-option-label"><label for="bafg_after_label">After Label <div class="bafg-tooltip"><span>?</span>
                        <div class="bafg-tooltip-info">Pro feature!</div>
                    </div></label></td>
            <td class="bafg-option-content">
                <input type="text" class="regular-text" name="bafg_after_label" id="bafg_after_label" value="After" disabled>
                <p>Set a custom label for the title "After".</p>
            </td>
        </tr>
        <tr class="bafg_auto_slide">
            <td class="bafg-option-label"><label for="bafg_auto_slide">Auto Slide <div class="bafg-tooltip"><span>?</span>
                        <div class="bafg-tooltip-info">Pro feature!</div>
                    </div></label></td>
            <td class="bafg-option-content">
                <ul>
                    <li><input type="radio" name="bafg_auto_slide" id="bafg_auto_slide1" value="true" checked="checked"> <label for="bafg_auto_slide1">Yes</label></li>
                    <li><input type="radio" name="bafg_auto_slide" id="bafg_auto_slide2" value="false"> <label for="bafg_auto_slide2">No</label></li>
                </ul>
                <p>The before and after image will slide automatically.</p>
            </td>
        </tr>
        <tr class="bafg_slide_handle">
            <td class="bafg-option-label"><label for="bafg_slide_handle">Disable Handle <div class="bafg-tooltip"><span>?</span>
                        <div class="bafg-tooltip-info">Pro feature!</div>
                    </div></label></td>
            <td class="bafg-option-content">
                <ul>
                    <li><input type="radio" name="bafg_slide_handle" id="bafg_slide_handle1" value="yes" disabled> <label for="bafg_slide_handle1">Yes</label></li>
                    <li><input type="radio" name="bafg_slide_handle" id="bafg_slide_handle2" value="no" checked="checked" disabled> <label for="bafg_slide_handle2">No</label></li>
                </ul>
                <p>Disable the slider handle.</p>
            </td>
        </tr>
        <tr class="bafg_move_slider_on_hover" style="display: none">
            <td class="bafg-option-label"><label for="bafg_move_slider_on_hover">Move slider on mouse hover? <div class="bafg-tooltip"><span>?</span>
                        <div class="bafg-tooltip-info">Pro feature! The slider handle will puse if you select "No".</div>
                    </div></label></td>
            <td class="bafg-option-content">
                <ul>
                    <li><input type="radio" name="bafg_move_slider_on_hover" id="bafg_move_slider_on_hover1" value="yes" disabled> <label for="bafg_move_slider_on_hover1">Yes</label></li>
                    <li><input type="radio" name="bafg_move_slider_on_hover" id="bafg_move_slider_on_hover2" value="no" checked="checked" disabled> <label for="bafg_move_slider_on_hover2">No</label></li>
                </ul>
            </td>
        </tr>
        <tr>
            <td class="bafg-option-label"><label for="bafg_click_to_move">Click to Move <div class="bafg-tooltip"><span>?</span>
                        <div class="bafg-tooltip-info">Pro feature!</div>
                    </div></label></td>
            <td class="bafg-option-content">
                <ul>
                    <li><input type="radio" class="cmb2-option" name="bafg_click_to_move" id="bafg_click_to_move1" value="yes" disabled> <label for="bafg_click_to_move1">Yes</label></li>
                    <li><input type="radio" class="cmb2-option" name="bafg_click_to_move" id="bafg_click_to_move2" value="no" checked="checked" disabled> <label for="bafg_click_to_move2">No</label></li>
                </ul>
                <p>Allow a user to click (or tap) anywhere on the image to move the slider to that location.</p>
            </td>
        </tr>
        <tr>
            <td class="bafg-option-label"><label for="bafg_no_overlay">Show Overlay <div class="bafg-tooltip"><span>?</span>
                        <div class="bafg-tooltip-info">Pro feature!</div>
                    </div></label></td>
            <td class="bafg-option-content">
                <ul>
                    <li><input type="radio" name="bafg_no_overlay" id="bafg_no_overlay1" value="yes" checked="checked" disabled> <label for="bafg_no_overlay1">Yes</label></li>
                    <li><input type="radio" name="bafg_no_overlay" id="bafg_no_overlay2" value="no" disabled> <label for="bafg_no_overlay2">No</label></li>
                </ul>
                <p>Show overlay on the before and after image.</p>
            </td>
        </tr>
    </table>
</div>

<div id="bafg_gallery_style" class="bafg-tabcontent">
    <table class="bafg-option-table">
        <tr>
            <td class="bafg-option-label"><label for="bafg_before_after_style">Label Style <div class="bafg-tooltip"><span>?</span>
                        <div class="bafg-tooltip-info">Pro feature!</div>
                    </div></label></td>
            <td class="bafg-option-content">
                <select name="bafg_before_after_style" id="bafg_before_after_style">
                    <option value="default" selected="selected">Default</option>
                    <option value="design-1">Style 1</option>
                    <option value="design-2">Style 2</option>
                    <option value="design-3">Style 3</option>
                    <option value="design-4">Style 4</option>
                </select>
                <p>Select a style for the before and after label.</p>
            </td>
        </tr>
        <tr>
            <td class="bafg-option-label">
                <label for="bafg_before_label_background">Before Label Background <div class="bafg-tooltip"><span>?</span>
                        <div class="bafg-tooltip-info">Pro feature!</div>
                    </div></label>
            </td>
            <td class="bafg-option-content"><input id="bafg_before_label_background" class="bafg-color-field" type="text" name="bafg_before_label_background" value="" /></td>
        </tr>
        <tr>
            <td class="bafg-option-label">
                <label for="bafg_before_label_color">Before Text Color <div class="bafg-tooltip"><span>?</span>
                        <div class="bafg-tooltip-info">Pro feature!</div>
                    </div></label>
            </td>
            <td class="bafg-option-content"><input id="bafg_before_label_color" class="bafg-color-field" type="text" name="bafg_before_label_color" value="" /></td>
        </tr>
        <tr>
            <td class="bafg-option-label">
                <label for="bafg_after_label_background">After Label Background <div class="bafg-tooltip"><span>?</span>
                        <div class="bafg-tooltip-info">Pro feature!</div>
                    </div></label>
            </td>
            <td class="bafg-option-content"><input id="bafg_after_label_background" class="bafg-color-field" type="text" name="bafg_after_label_background" value="" /></td>
        </tr>
        <tr>
            <td class="bafg-option-label">
                <label for="bafg_after_label_color">After Text Color <div class="bafg-tooltip"><span>?</span>
                        <div class="bafg-tooltip-info">Pro feature!</div>
                    </div></label>
            </td>
            <td class="bafg-option-content"><input id="bafg_after_label_color" class="bafg-color-field" type="text" name="bafg_after_label_color" value="" /></td>
        </tr>
    </table>
</div>
<?php

$contents = ob_get_clean();

echo apply_filters( 'bafg_meta_fields', $contents, $post );

}
}
//Metabox shortcode
function bafg_shortcode_callback(){
    $bafg_scode = isset($_GET['post']) ? '[bafg id="'.$_GET['post'].'"]' : '';
    ?>
    <input type="text" name="bafg_display_shortcode" id="bafg_display_shortcode" value="<?php echo esc_attr($bafg_scode); ?>" readonly onclick="bafgCopyShortcode()">
    <?php
}

//save meta value with save post hook
add_action('save_post', 'save_post');
function save_post ( $post_id ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
        return;

    if ( ! isset( $_POST[ 'bafg_meta_box_noncename' ] ) || ! wp_verify_nonce( $_POST['bafg_meta_box_noncename'], 'bafg_meta_box_nonce' ) )
        return;

    if ( ! current_user_can( 'edit_posts' ) )
        return;

    if( isset($_POST['bafg_before_image']) ){
        update_post_meta( $post_id, 'bafg_before_image', esc_url_raw( $_POST['bafg_before_image'] ) );
    }
    if( isset($_POST['bafg_after_image']) ){
        update_post_meta( $post_id, 'bafg_after_image', esc_url_raw( $_POST['bafg_after_image'] ) );
    }
    if( isset($_POST['bafg_image_styles']) ){
        update_post_meta( $post_id, 'bafg_image_styles', esc_attr( $_POST['bafg_image_styles'] ) );
    }
    
    do_action( 'bafg_save_post_meta', $post_id );

}
