<div id="bafg_gallery_generator">
	<h2><?php echo esc_html__( 'Generate gallery shortcode', 'bafg' ); ?></h2>
	<label for="bafg_gallery_cata"><?php echo esc_html__( 'Category:', 'bafg' ); ?></label><br>
	<select id="bafg_gallery_cata">
		<option value=""><?php echo esc_html__( '-Select category-', 'bafg' ); ?></option>
		<?php
		$terms = get_terms( array(
			'taxonomy' => 'bafg_gallery',
			'hide_empty' => false,
		));
		foreach( $terms as $term ) :
		?>
		<option value="<?php echo esc_attr($term->term_id); ?>"><?php echo esc_html($term->name); ?></option>
		<?php
		endforeach;
		?>
	</select>
	<label for="bafg_gallery_column"><?php echo esc_html__( 'Column:', 'bafg' ); ?></label>
	<select id="bafg_gallery_column">
		<option value="<?php echo esc_attr('2'); ?>"><?php echo esc_html__( '2 Column', 'bafg' ); ?></option>
		<option value="<?php echo esc_attr('3'); ?>"><?php echo esc_html__( '3 Column', 'bafg' ); ?></option>
		<option value="<?php echo esc_attr('4'); ?>"><?php echo esc_html__( '4 Column', 'bafg' ); ?></option>
	</select>
	<label for="bafg_gallery_item"><?php echo esc_html__( 'Max Items:', 'bafg' ); ?></label>
	<input id="bafg_gallery_item" type="text" value="" placeholder="Unlimited">
	
	<input id="bafg_gallery_shortcode_generator" class="button button-primary" type="submit" value="Generate Shortcode">
	
	<label for="bafg_gallery_shortcode"><?php echo esc_html__( 'Shortcode:', 'bafg' ); ?></label>
	<input id="bafg_gallery_shortcode" type="text" value="" readonly>
	<div id="bafg_gallery_shortcode_copy_alert"><?php echo esc_html__( 'Shortcode Copied!', 'bafg' ); ?></div>

</div>