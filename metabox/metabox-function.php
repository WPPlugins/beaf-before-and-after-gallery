<?php 
// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit();
}

// Metabox Field Start
function bafg_custom_metabox(){
    
    /*
    * Metabox for BAFG
    */
	$bafg_field = new_cmb2_box( array(
		'id'            => 'bafg_metabox',
		'title'         => esc_html__( 'Before and After Image', 'bafg' ),
		'object_types'  => array( 'bafg' ), // Post type
		'context'       => 'normal',
	) );
    
    $bafg_field->add_field( array(
		'id'         => 'bafg_before_after_method',
        'type' => 'hidden',
	) );
    
    $bafg_field->add_field( array(
		'name'       => '',
		'id'         => 'bafg_pro_feature1',
		'type'             => 'radio',
	) );

	$bafg_field->add_field( array(
		'name'       => esc_html__( 'Add Before Image', 'bafg' ),
		'desc'       => esc_html__( 'Add your before image ', 'bafg' ),
		'id'         => 'bafg_before_image',
		'type'       => 'file',
	) );

	$bafg_field->add_field( array(
		'name'       => esc_html__( 'Add After Image', 'bafg' ),
		'desc'       => esc_html__( 'Add your after image', 'bafg' ),
		'id'         => 'bafg_after_image',
		'type'       => 'file',
	) );
    
    $bafg_field->add_field( array(
		'id'         => 'bafg_before_after_image',
		'type'       => 'hidden',
	) );
    
    $bafg_field->add_field( array(
		'id'         => 'bafg_filter_style',
		'type'       => 'hidden',
	) );
    
    $bafg_field->add_field( array(
		'id'         => 'bafg_filter_apply',
		'type'       => 'hidden',
	) );
    
    $bafg_field->add_field( array(
		'name'       => '',
		'id'         => 'bafg_pro_feature2',
		'type'             => 'radio',
	) );
    
    $bafg_field->add_field( array(
		'name'       => '',
		'id'         => 'bafg_pro_feature3',
		'type'             => 'radio',
	) );
    
    $bafg_field->add_field( array(
		'name'       => esc_html__( 'Orientation Style', 'bafg' ),
		'id'         => 'bafg_image_styles',
		'type'             => 'radio',
        'default'          => 'vertical',
        'options'          => array(
            'vertical' => '<img src="'.plugin_dir_url( __FILE__ ).'../assets/image/v.jpg" />',
            'horizontal' => '<img src="'.plugin_dir_url( __FILE__ ).'../assets/image/h.jpg" />',
        ),
	) );

    $bafg_field->add_field( array(
		'name'       => '',
		'id'         => 'bafg_pro_feature4',
		'type'             => 'radio',
	) );
    
    /*
    * Metabox for shortcode
    */
	$bafg_shortcode = new_cmb2_box( array(
		'id'            => 'bafg_shortcode_metabox',
		'title'         => esc_html__( 'Shortcode', 'bafg' ),
		'object_types'  => array( 'bafg' ), // Post type
		'context'       => 'side',
	) );

    $bafg_scode = isset($_GET['post']) ? '[bafg id="'.$_GET['post'].'"]' : '';
    
	$bafg_shortcode->add_field( array(
		'id'         => 'bafg_display_shortcode',
		'type'       => 'text',
        'default'    => esc_attr($bafg_scode),
        'before_row'    => '<div class="bafg-shortcode-wraper" onclick="bafgCopyShortcode()">',
        'after_row'    => '</div>',
        'attributes' => array(
            'readonly' => ''
        )
	) );
}
add_action( 'cmb2_admin_init', 'bafg_custom_metabox' );
