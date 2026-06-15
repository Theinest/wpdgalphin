<?php
/*
Extension Name: Buttons
Extension Preview: -
Description:
Version: 1.0
Author: Crumina
Author URI: https://wpcode.pro/
*/

if ( ! defined( 'ABSPATH' ) ) {
	header( 'HTTP/1.0 403 Forbidden' );
	exit;
}

$live_tmpl   = KC_SEOSIGHT_ADDONS_PL_PATH . '/shortcodes/live_editor/';
$images_path = KC_SEOSIGHT_ADDONS_PL_URL . '/images/';

if ( function_exists( 'seosight_button_colors' ) ) {
	$button_colors = seosight_button_colors();
} else {
	$button_colors = array();
}

if ( function_exists( 'kc_add_map' ) ) {
	kc_add_map(
	// Buttons
		array(
			'crum_button' => array(
				'name'        => esc_html__( 'Button', 'kingcomposer-seosight' ),
				'icon'        => 'kc-icon-button',
				'category'    => esc_html__( 'SeoSight', 'kingcomposer-seosight' ),
				'live_editor' => $live_tmpl . 'crum_button.tpl',
				'params'      => array(
					'general' => array(
						array(
							'type'        => 'text',
							'label'       => esc_html__( 'Label', 'kingcomposer-seosight' ),
							'description' => esc_html__( 'This is the text that appears on your button', 'kingcomposer-seosight' ),
							'name'        => 'label',
							'value'       => 'Text Button',
							'admin_label' => true
						),
						array(
							'type'        => 'link',
							'label'       => esc_html__( 'Link', 'kingcomposer-seosight' ),
							'name'        => 'link',
							'description' => esc_html__( 'Add your relative URL. Each URL contains link, anchor text and target attributes.', 'kingcomposer-seosight' ),
						),
						array(
							'type'  => 'toggle',
							'name'  => 'show_icon',
							'label' => esc_html__( 'Show Icon?', 'kingcomposer-seosight' ),
							'value' => 'no',

						),
						array(
							'type'        => 'icon_picker',
							'name'        => 'icon',
							'label'       => esc_html__( 'Icon', 'kingcomposer-seosight' ),
							'value'       => 'fa-leaf',
							'description' => esc_html__( 'Select icon for button', 'kingcomposer-seosight' ),
							'relation'    => array(
								'parent'    => 'show_icon',
								'show_when' => 'yes'
							)
						),
						array(
							'type'     => 'dropdown',
							'name'     => 'icon_position',
							'label'    => esc_html__( 'Icon position', 'kingcomposer-seosight' ),
							'value'    => 'left',
							'options'  => array(
								'left'  => esc_html__( 'Left', 'kingcomposer-seosight' ),
								'right' => esc_html__( 'Right', 'kingcomposer-seosight' ),
							),
							'relation' => array(
								'parent'    => 'show_icon',
								'show_when' => 'yes'
							)
						),
						array(
							'type'        => 'radio',
							'name'        => 'align',
							'label'       => esc_html__( 'Horizontal align', 'kingcomposer-seosight' ),
							'description' => esc_html__( 'The horizontal alignment of elements', 'kingcomposer-seosight' ),
							'options'     => array(
								'none'         => esc_html__( 'Inline', 'kingcomposer-seosight' ),
								'align-left'   => esc_html__( 'Left', 'kingcomposer-seosight' ),
								'align-center' => esc_html__( 'Centered', 'kingcomposer-seosight' ),
								'align-right'  => esc_html__( 'Right', 'kingcomposer-seosight' ),
							),
							'value'       => 'none'
						),
						array(
							'name'        => 'onclick',
							'label'       => esc_html__( 'On Click', 'kingcomposer-seosight' ),
							'type'        => 'text',
							'description' => esc_html__( 'Content of on click attribute for element.', 'kingcomposer-seosight' ),
						),
						array(
							'name'        => 'ex_class',
							'label'       => esc_html__( 'Button extra class', 'kingcomposer-seosight' ),
							'type'        => 'text',
							'description' => esc_html__( 'Add class name for a tag.', 'kingcomposer-seosight' )
						),
						array(
							'name'        => 'element_id',
							'label'       => esc_html__( 'Button ID attribute', 'kingcomposer-seosight' ),
							'type'        => 'text',
							'description' => esc_html__( 'Only latin charters must be used', 'kingcomposer-seosight' )
						),
						array(
							'name'        => 'el_class',
							'label'       => esc_html__( 'Module additional class', 'kingcomposer-seosight' ),
							'type'        => 'text',
							'description' => esc_html__( 'If you wish to style a particular content element differently, please add a class name to this field and refer to it in your custom CSS file.', 'kingcomposer-seosight' ),
						)
					),
					'styling' => array(
						array(
							'name'    => 'color',
							'label'   => esc_html__( 'Color', 'kingcomposer-seosight' ),
							'type'    => 'select', // or 'short-select'
							'attr'    => array( 'class' => 'colored-options' ),
							'options' => $button_colors,
							'value'   => 'primary'
						),
						array(
							'name'    => 'size',
							'type'    => 'radio',
							'value'   => 'medium',
							'label'   => esc_html__( 'Button size', 'kingcomposer-seosight' ),
							'options' => array(
								'small'  => esc_html__( 'Small', 'kingcomposer-seosight' ),
								'medium' => esc_html__( 'Medium', 'kingcomposer-seosight' ),
								'large'  => esc_html__( 'Large', 'kingcomposer-seosight' ),
							),
							'inline'  => true,
						),
						array(
							'name'        => 'outlined',
							'label'       => esc_html__( 'Outlined button', 'kingcomposer-seosight' ),
							'type'        => 'toggle',
							'description' => esc_html__( 'Button with border and transparent background', 'kingcomposer-seosight' ),
						),
						array(
							'name'        => 'shadow',
							'label'       => esc_html__( 'Drop shadow', 'kingcomposer-seosight' ),
							'type'        => 'toggle',
							'description' => esc_html__( 'Buttons shadow effect on hover', 'kingcomposer-seosight' ),
						),
						array(
							'type'    => 'css',
							'label'   => esc_html__( 'css', 'kingcomposer-seosight' ),
							'name'    => 'custom_css',
							'options' => array(
								array(
									'screens'                         => "any,1024,999,767,479",
									'Style'                           => array(
										array(
											'property' => 'color',
											'label'    => 'Text Color',
											'selector' => '.btn'
										),
										array(
											'property' => 'background-color',
											'label'    => 'Background Color',
											'selector' => '.btn'
										),
										array(
											'property' => 'font-family',
											'label'    => 'Font Family',
											'selector' => '.btn'
										),
										array(
											'property' => 'font-size',
											'label'    => 'Text Size',
											'selector' => '.btn'
										),
										array(
											'property' => 'line-height',
											'label'    => 'Line Height',
											'selector' => '.btn'
										),
										array(
											'property' => 'font-weight',
											'label'    => 'Font Weight',
											'selector' => '.btn'
										),
										array(
											'property' => 'font-family',
											'label'    => 'Font Family',
											'selector' => '.btn'
										),
										array(
											'property' => 'text-transform',
											'label'    => 'Text Transform',
											'selector' => '.btn'
										),
										array(
											'property' => 'letter-spacing',
											'label'    => 'Letter Spacing',
											'selector' => '.btn'
										),
										array( 'property' => 'border', 'label' => 'Border', 'selector' => '.btn' ),
										array(
											'property' => 'border-radius',
											'label'    => 'Border Radius',
											'selector' => '.btn'
										),
									),
									esc_html__( 'Icon', 'kingcomposer-seosight' )  => array(
										array(
											'property' => 'font-size',
											'label'    => 'Icon Size',
											'selector' => '.btn i'
										),
										array(
											'property' => 'padding',
											'label'    => 'Icon Spacing',
											'selector' => '.btn i'
										)
									),
									esc_html__( 'Hover', 'kingcomposer-seosight' ) => array(
										array(
											'property' => 'color',
											'label'    => 'Text Color',
											'selector' => '.btn:hover'
										),
										array(
											'property' => 'background-color',
											'label'    => 'Background Color',
											'selector' => '.btn:hover'
										),
										array(
											'property' => 'border',
											'label'    => 'Border',
											'selector' => '.btn:hover'
										),
										array(
											'property' => 'border-radius',
											'label'    => 'Border Radius Hover',
											'selector' => '.btn:hover'
										)
									)
								)
							)
						),
					),
					'animate' => array(
						array(
							'name' => 'animate',
							'type' => 'animate'
						)
					),
				)
			),
		)
	);
}
