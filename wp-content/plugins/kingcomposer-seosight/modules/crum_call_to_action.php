<?php
/*
Extension Name: Call To Action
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
		array(
			'crum_call_to_action' => array(
				'name'          => esc_html__( 'Call To Action', 'kingcomposer-seosight' ),
				'title'         => esc_html__( 'Title, subtitle and button link', 'kingcomposer-seosight' ),
				'icon'          => 'kc-crum-icon kc-crum-icon-call-to-action-v2',
				'category'      => esc_html__( 'SeoSight', 'kingcomposer-seosight' ),
				'wrapper_class' => 'clearfix',
				'description'   => esc_html__( 'Display call to action styles.', 'kingcomposer-seosight' ),
				'params'        => array(
					'general' => array(
						array(
							'type'        => 'radio_image',
							'label'       => esc_html__( 'Select Template', 'kingcomposer-seosight' ),
							'name'        => 'layout',
							'admin_label' => false,
							'options'     => array(
								'standard' => $images_path . 'call-to-action-2.png',
								'center'   => $images_path . 'call-to-action-1.png',
							),
							'value'       => 'standard'
						),
						array(
							'type'        => 'text',
							'label'       => esc_html__( 'Title', 'kingcomposer-seosight' ),
							'name'        => 'title',
							'admin_label' => true,
							'value'       => 'Tell Us About Your Project',
							'description' => esc_html__( 'Enter title for form.', 'kingcomposer-seosight' )
						),
						array(
							'type'  => 'textarea',
							'name'  => 'desc',
							'label' => esc_html__( 'Description', 'kingcomposer-seosight' ),
						),
						array(
							'type'        => 'toggle',
							'label'       => esc_html__( 'Show Button', 'kingcomposer-seosight' ),
							'name'        => 'show_link',
							'description' => esc_html__( 'Display button in form.', 'kingcomposer-seosight' ),
							'value'       => 'yes'
						),
						array(
							'type'        => 'link',
							'label'       => esc_html__( 'Button URL (Link)', 'kingcomposer-seosight' ),
							'name'        => 'link',
							'description' => esc_html__( 'Add link to button.', 'kingcomposer-seosight' ),
							'relation'    => array(
								'parent'    => 'show_link',
								'show_when' => 'yes'
							)
						),
						array(
							'name'     => 'btn_color',
							'label'    => esc_html__( 'Color', 'kingcomposer-seosight' ),
							'type'     => 'select', // or 'short-select'
							'options'  => $button_colors,
							'relation' => array(
								'parent'    => 'link',
								'show_when' => 'yes'
							)
						),
						array(
							'name'     => 'btn_size',
							'type'     => 'radio',
							'value'    => 'medium',
							'label'    => esc_html__( 'Button size', 'kingcomposer-seosight' ),
							'options'  => array(
								'small'  => esc_html__( 'Small', 'kingcomposer-seosight' ),
								'medium' => esc_html__( 'Medium', 'kingcomposer-seosight' ),
								'large'  => esc_html__( 'Large', 'kingcomposer-seosight' ),
							),
							'inline'   => true,
							'relation' => array(
								'parent'    => 'link',
								'show_when' => 'yes'
							)
						),
						array(
							'name'        => 'outlined',
							'label'       => esc_html__( 'Outlined button', 'kingcomposer-seosight' ),
							'type'        => 'toggle',
							'description' => esc_html__( 'Button with border and transparent background', 'kingcomposer-seosight' ),
							'relation'    => array(
								'parent'    => 'link',
								'show_when' => 'yes'
							)
						),
						array(
							'name'        => 'custom_class',
							'label'       => esc_html__( 'Extra class', 'kingcomposer-seosight' ),
							'type'        => 'text',
							'description' => esc_html__( 'If you wish to style a particular content element differently, please add a class name to this field and refer to it in your custom CSS file.', 'kingcomposer-seosight' ),
						)
					),
					'styling' => array(
						array(
							'name'    => 'css_custom',
							'type'    => 'css',
							'options' => array(
								array(
									'screens'                             => "any,1024,999,767,479",
									esc_html__( 'Title', 'kingcomposer-seosight' )     => array(
										array(
											'property' => 'color',
											'label'    => 'Color',
											'selector' => '.heading-title'
										),
										array(
											'property' => 'font-family',
											'label'    => 'Font Family',
											'selector' => '.heading-title'
										),
										array(
											'property' => 'font-size',
											'label'    => 'Font Size',
											'selector' => '.heading-title'
										),
										array(
											'property' => 'font-weight',
											'label'    => 'Font Weight',
											'selector' => '.heading-title'
										),
										array(
											'property' => 'line-height',
											'label'    => 'Line Height',
											'selector' => '.heading-title'
										),
										array(
											'property' => 'text-transform',
											'label'    => 'Text Transform',
											'selector' => '.heading-title'
										),
									),
									esc_html__( 'Sub Title', 'kingcomposer-seosight' ) => array(
										array(
											'property' => 'color',
											'label'    => 'Color',
											'selector' => '.heading-text'
										),
										array(
											'property' => 'font-family',
											'label'    => 'Font Family',
											'selector' => '.heading-text'
										),
										array(
											'property' => 'font-size',
											'label'    => 'Font Size',
											'selector' => '.heading-text'
										),
										array(
											'property' => 'font-weight',
											'label'    => 'Font Weight',
											'selector' => '.heading-text'
										),
										array(
											'property' => 'line-height',
											'label'    => 'Line Height',
											'selector' => '.heading-text'
										),
										array(
											'property' => 'text-transform',
											'label'    => 'Text Transform',
											'selector' => '.heading-text'
										),
									),
								)
							)
						)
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