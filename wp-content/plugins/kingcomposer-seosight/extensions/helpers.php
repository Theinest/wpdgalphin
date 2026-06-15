<?php
if ( !function_exists( 'seosight_button_colors' ) ) :

	/**
	 * List of button color variations for options;
	 *
	 * @return array
	 */
	function seosight_button_colors() {
		$colors = array(
			'primary'		 => esc_html__( 'Primary color', 'seosight' ),
			'secondary'		 => esc_html__( 'Secondary color', 'seosight' ),
			'white'			 => esc_html__( 'White', 'seosight' ),
			'dark'			 => esc_html__( 'Dark', 'seosight' ),
			'gray'			 => esc_html__( 'Gray', 'seosight' ),
			'blue'			 => esc_html__( 'Blue', 'seosight' ),
			'purple'		 => esc_html__( 'Purple', 'seosight' ),
			'breez'			 => esc_html__( 'Breez', 'seosight' ),
			'orange'		 => esc_html__( 'Orange', 'seosight' ),
			'yellow'		 => esc_html__( 'Yellow', 'seosight' ),
			'green'			 => esc_html__( 'Green', 'seosight' ),
			'dark-gray'		 => esc_html__( 'Dark gray', 'seosight' ),
			'brown'			 => esc_html__( 'Brown', 'seosight' ),
			'rose'			 => esc_html__( 'Rose', 'seosight' ),
			'violet'		 => esc_html__( 'Violet', 'seosight' ),
			'olive'			 => esc_html__( 'Olive', 'seosight' ),
			'light-green'	 => esc_html__( 'Light green', 'seosight' ),
			'dark-blue'		 => esc_html__( 'Dark blue', 'seosight' ),
		);

		return $colors;
	}

endif;
