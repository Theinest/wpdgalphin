<?php
/*
Extension Name: Styled UL list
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

if ( function_exists( 'kc_add_map' ) ) {
	kc_add_map(
	// Buttons
		array(
			'crum_ul_style' => array(
				'name'        => esc_html__( 'Styled UL list', 'kingcomposer-seosight' ),
				'title'       => esc_html__( 'Styled UL list', 'kingcomposer-seosight' ),
				'icon'        => 'kc-crum-icon kc-crum-icon-styled-list',
				'category'    => esc_html__( 'SeoSight', 'kingcomposer-seosight' ),
				'live_editor' => $live_tmpl . 'crum_ul_style.tpl',
				'params'      => array(
					'general' => array(
						array(
							'type'        => 'editor',
							'name'        => 'desc',
							'label'       => esc_html__( 'Text', 'kingcomposer-seosight' ),
							'admin_label' => false,
						),
						array(
							'name'        => 'list_icon',
							'label'       => esc_html__( 'List icon', 'kingcomposer-seosight' ),
							'type'        => 'radio',
							'options'     => array(
								'seoicon-check'       => esc_html__( 'Check', 'kingcomposer-seosight' ),
								'seoicon-right-arrow' => esc_html__( 'Arrow', 'kingcomposer-seosight' ),
								'custom'              => esc_html__( 'Custom', 'kingcomposer-seosight' ),
							),
							'value'       => 'seoicon-check',
							'description' => esc_html__( 'Icon will display before each list item', 'kingcomposer-seosight' ),
						),
						array(
							'name'        => 'icon',
							'label'       => esc_html__( 'Select Icon', 'kingcomposer-seosight' ),
							'type'        => 'icon_picker',
							'value'       => 'fa-leaf',
							'description' => esc_html__( 'Choose an icon to display', 'kingcomposer-seosight' ),
							'relation'    => array(
								'parent'    => 'list_icon',
								'show_when' => 'custom'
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
									'screens'                        => "any,1024,999,767,479",
									esc_html__( 'Text', 'kingcomposer-seosight' ) => array(
										array( 'property' => 'color', 'label' => 'Color', 'selector' => 'li' ),
										array(
											'property' => 'color',
											'label'    => 'On Hover',
											'selector' => 'li:hover, li:hover a'
										),
										array(
											'property' => 'font-family',
											'label'    => 'Font Family',
											'selector' => 'li'
										),
										array(
											'property' => 'font-size',
											'label'    => 'Font Size',
											'selector' => 'li'
										),
										array(
											'property' => 'font-weight',
											'label'    => 'Font Weight',
											'selector' => 'li'
										),
									),
									esc_html__( 'Icon', 'kingcomposer-seosight' ) => array(
										array(
											'property' => 'color',
											'label'    => 'Color Icon ',
											'selector' => 'li i'
										),
										array(
											'property' => 'font-size',
											'label'    => 'Size Icon',
											'selector' => 'li i'
										),
									),
									esc_html__( 'Box', 'kingcomposer-seosight' )  => array(
										array( 'property' => 'margin', 'label' => 'Margin', 'selector' => 'ul' ),
										array( 'property' => 'padding', 'label' => 'Padding', 'selector' => 'ul' )
									)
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