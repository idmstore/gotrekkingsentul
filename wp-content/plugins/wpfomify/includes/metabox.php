<?php
function ibx_wpfomo_metabox_args() {
	return array(
		'id'            => 'ibx-wpfomo',
		'title'         => __( 'WPfomify', 'ibx-wpfomo' ),
		'object_types'  => array( 'ibx_wpfomo' ),
		'context'       => 'normal',
		'priority'      => 'high',
		'show_header'   => false,
		'fields_prefix' => 'ibx_wpfomo_',
		'tabnumber'     => true,
		'layout'        => 'horizontal',
		'tabs'          => apply_filters(
			'ibx_wpfomo_metabox_fields',
			array(
				'configuration' => array(
					'title'    => __( 'Source', 'ibx-wpfomo' ),
					'sections' => array(
						'config'               => array(
							'title'  => __( 'Select Source', 'ibx-wpfomo' ),
							'fields' => array(
								'type'               => apply_filters(
									'ibx_wpfomo_field_fomo_type',
									array(
										'type'     => 'select',
										'label'    => __( 'I would like to display', 'ibx-wpfomo' ),
										'default'  => 'conversion',
										'options'  => IBX_WPFomo_Helper::get_notification_types(),
										'toggle'   => array(
											'fomo_bar'   => ibx_wpfomo_fomo_bar_toggle_data(),
											'conversion' => ibx_wpfomo_conversion_toggle_data(),
											'reviews'    => ibx_wpfomo_reviews_toggle_data(),
										),
										'hide'     => array(
											'fomo_bar'   => array(
												'sections' => array( 'csv_fields_section', 'import_csv', 'custom_form_url' ),
												'fields'   => array( 'reviews_source', 'notification_layout', 'notification_msg', 'conversion_group', 'notification_custom_form_msg', 'custom_form_entries', 'csv_form_entries', 'custom_form_target_url' ),
											),
											'reviews'    => array(
												'sections' => array( 'csv_fields_section', 'import_csv', 'custom_form_url' ),
												'fields'   => array( 'notification_msg', 'conversion_group', 'notification_custom_form_msg', 'custom_form_target_url', 'custom_form_entries', 'csv_form_entries' ),
											),
											'conversion' => array(
												'sections' => array( 'csv_fields_section' ),
												'fields'   => array( 'reviews_source', 'custom_form_entries', 'csv_form_entries' ),
											),

										),
										'priority' => 50,
									)
								),
								'conversions_source' => apply_filters(
									'ibx_wpfomo_field_conversions_source',
									array(
										'type'     => 'select',
										'label'    => __( 'From', 'ibx-wpfomo' ),
										'default'  => IBX_WPFomo_Helper::get_default_conversion_source(),
										'options'  => array(
											'custom'     => __( 'Custom', 'ibx-wpfomo' ),
											'custom_form_url' => __( 'Custom Form URL', 'ibx-wpfomo' ),
											'import_csv' => __( 'Import CSV', 'ibx-wpfomo' ),
										),
										'toggle'   => array(
											'custom'     => array(
												'fields' => array( 'notification_msg', 'conversion_group' ),
											),
											'import_csv' => array(
												'sections' => array( 'import_csv' ),
												'fields'   => array( 'notification_msg', 'csv_form_entries' ),
											),
											'custom_form_url' => array(
												'sections' => array( 'custom_form_url' ),
												'fields'   => array( 'notification_custom_form_msg', 'custom_form_target_url', 'custom_form_entries' ),
											),

										),
										'hide'     => array( 'sections' => array( 'csv_fields_section' ) ),
										'priority' => 100,
									)
								),
								'reviews_source'     => apply_filters(
									'ibx_wpfomo_field_reviews_source',
									array(
										'type'     => 'select',
										'label'    => __( 'From', 'ibx-wpfomo' ),
										'default'  => IBX_WPFomo_Helper::get_default_reviews_source(),
										'options'  => array(
											'custom' => __( 'Custom', 'ibx-wpfomo' ),
										),
										'toggle'   => array(
											'custom' => array(
												'fields' => array( 'reviews_group', 'review_template' ),
											),
										),
										'hide'     => array(
											'custom' => array(
												'fields' => array( 'notification_msg', 'notification_custom_form_msg' ),
											),
										),
										'priority' => 101,
									)
								),
							),
						),
						'import_csv'           => array(
							'title'       => __( 'Import CSV', 'ibx-wpfomo' ),
							'description' => __( 'Import conversion data from csv file.', 'ibx-wpfomo' ),
							'fields'      => array(
								'csv_import_file'     => array(
									'type'        => 'file',
									'label'       => __( 'Select file', 'ibx-wpfomo' ),
									'description' => __( 'Select csv file and click "Upload".', 'ibx-wpfomo' ),
									'accept'      => '.csv',
									'sanitize'    => false,
									'default'     => '0',
									'priority'    => 500,
								),
								'download_sample_csv' => array(
									'type'     => 'button',
									'label'    => __( 'Download Sample CSV file', 'ibx-wpfomo' ),
									'text'     => __( 'Download Sample CSV', 'ibx-wpfomo' ),
									'url'      => IBX_WPFOMO_URL . 'data/import.csv',
									'download' => 'sample.csv',
									'priority' => 500,
								),
							),

						),
						'csv_fields_section'   => array(
							'title'  => __( 'Fields Mapping', 'ibx-wpfomo' ),
							'class'  => 'hide',
							'fields' => array(
								'csv_title_field'   => array(
									'type'    => 'select',
									'class'   => 'csv_column_fields',
									'label'   => __( 'Product Title', 'ibx-wpfomo' ),
									'default' => '',
									'options' => array(
										'' => __( 'Select', 'ibx-wpfomo' ),
									),

								),
								'csv_email_field'   => array(
									'type'     => 'select',
									'class'    => 'csv_column_fields',
									'label'    => __( 'Email', 'ibx-wpfomo' ),
									'default'  => '',
									'options'  => array(
										'' => __( 'Select', 'ibx-wpfomo' ),
									),
									'priority' => 500,
								),
								'csv_name_field'    => array(
									'type'     => 'select',
									'class'    => 'csv_column_fields',
									'label'    => __( 'Name', 'ibx-wpfomo' ),
									'default'  => '',
									'options'  => array(
										'' => __( 'Select', 'ibx-wpfomo' ),
									),
									'priority' => 500,
								),
								'csv_time_field'    => array(
									'type'     => 'select',
									'class'    => 'csv_column_fields',
									'label'    => __( 'Time', 'ibx-wpfomo' ),
									'default'  => '',
									'options'  => array(
										'' => __( 'Select', 'ibx-wpfomo' ),
									),
									'priority' => 500,
								),
								'csv_country_field' => array(
									'type'     => 'select',
									'class'    => 'csv_column_fields',
									'label'    => __( 'Country', 'ibx-wpfomo' ),
									'default'  => '',
									'options'  => array(
										'' => __( 'Select', 'ibx-wpfomo' ),
									),
									'priority' => 500,
								),
								'csv_state_field'   => array(
									'type'     => 'select',
									'class'    => 'csv_column_fields',
									'label'    => __( 'State', 'ibx-wpfomo' ),
									'default'  => '',
									'options'  => array(
										'' => __( 'Select', 'ibx-wpfomo' ),
									),
									'priority' => 500,
								),
								'csv_city_field'    => array(
									'type'     => 'select',
									'class'    => 'csv_column_fields',
									'label'    => __( 'City', 'ibx-wpfomo' ),
									'default'  => '',
									'options'  => array(
										'' => __( 'Select', 'ibx-wpfomo' ),
									),
									'priority' => 500,
								),
								'csv_image_field'   => array(
									'type'     => 'select',
									'class'    => 'csv_column_fields',
									'label'    => __( 'Image Url', 'ibx-wpfomo' ),
									'default'  => '',
									'options'  => array(
										'' => __( 'Select', 'ibx-wpfomo' ),
									),
									'priority' => 500,
								),
								'csv_url_field'     => array(
									'type'     => 'select',
									'class'    => 'csv_column_fields',
									'label'    => __( 'Product Url', 'ibx-wpfomo' ),
									'default'  => '',
									'options'  => array(
										'' => __( 'Select', 'ibx-wpfomo' ),
									),
									'priority' => 500,
								),
							),
						),
						'custom_form_url'      => array(
							'title'       => __( 'Custom form url', 'ibx-wpfomo' ),
							'description' => __( 'Get conversions from forms availaible on a page.', 'ibx-wpfomo' ),
							'fields'      => array(
								'custom_form_url'          => array(
									'type'        => 'url',
									'label'       => __( 'Page URL', 'ibx-wpfomo' ),
									'placeholder' => '',
									'default'     => '',
									'help'        => __( 'Add URL of a page that contains form(s).', 'ibx-wpfomo' ),
									'priority'    => 150,
								),
								'custom_form_url_submit'   => array(
									'type'     => 'button',
									'label'    => __( 'Get Forms', 'ibx-wpfomo' ),
									'class'    => 'ibx_wpfomo_custom_form_url_submit',
									'priority' => 200,
								),
								'custom_form_title'        => array(
									'type'        => 'text',
									'label'       => __( 'Title', 'ibx-wpfomo' ),
									'placeholder' => __( 'Title', 'ibx-wpfomo' ),
									'default'     => __( 'Form', 'ibx-wpfomo' ),
									'required'    => true,
									'priority'    => 250,
								),
								'custom_form_parsed'       => array(
									'type'     => 'hidden',
									'default'  => '',
									'priority' => 300,
								),
								'custom_form_select'       => array(
									'type'     => 'select',
									'label'    => __( 'Select Form', 'ibx-wpfomo' ),
									'default'  => '',
									// 'options'    => array(
									// '' => __( 'Select', 'ibx-wpfomo' )
									// ),
									'priority' => 350,
								),
								'custom_form_name_select'  => array(
									'type'     => 'select',
									'label'    => __( 'Select Name Field', 'ibx-wpfomo' ),
									'default'  => '',
									'options'  => array(
										'' => __( 'Select', 'ibx-wpfomo' ),
									),
									'priority' => 400,
								),
								'custom_form_email_select' => array(
									'type'     => 'select',
									'label'    => __( 'Select Email Field', 'ibx-wpfomo' ),
									'default'  => '',
									// 'options'    => array(
									// '' => __( 'Select', 'ibx-wpfomo' )
									// ),
									'priority' => 450,
								),
								'custom_form_src_post'     => array(
									'type'     => 'hidden',
									'default'  => '',
									'priority' => 500,
								),
								'custom_form_unique_key_attr' => array(
									'type'     => 'hidden',
									'default'  => '',
									'priority' => 550,
								),
							),
						),
						'page_analytics'       => array(
							'title'               => __( 'Page Analytics', 'ibx-wpfomo' ),
							'description'         => __( 'Displays random values from the given range as visitor count.', 'ibx-wpfomo' ),
							'collapsable'         => true,
							'toggle_type'         => 'field',
							'togggle_field_label' => array( 'Off', 'On' ),
							'fields'              => array(
								'page_analytics_min_value' => array(
									'type'     => 'number',
									'label'    => __( 'Min Value', 'ibx-wpfomo' ),
									'default'  => '100',
									'min'      => '10',
									'priority' => 120,
								),
								'page_analytics_max_value' => array(
									'type'     => 'number',
									'label'    => __( 'Max Value', 'ibx-wpfomo' ),
									'default'  => '300',
									'max'      => '300',
									'priority' => 130,
								),
								'page_analytics_title'     => array(
									'type'        => 'text',
									'label'       => __( 'Title', 'ibx-wpfomo' ),
									'placeholder' => __( 'People', 'ibx-wpfomo' ),
									'default'     => __( 'People', 'ibx-wpfomo' ),
									'required'    => true,
									'priority'    => 140,
								),
								'page_analytics_msg'       => array(
									'type'        => 'text',
									'label'       => __( 'Message', 'ibx-wpfomo' ),
									'placeholder' => __( 'are currently viewing this page.', 'ibx-wpfomo' ),
									'default'     => __( 'are currently viewing this page.', 'ibx-wpfomo' ),
									'required'    => true,
									'priority'    => 150,
								),
							),
						),
						'conversion_analytics' => array(
							'title'               => __( 'Conversion Analytics', 'ibx-wpfomo' ),
							'description'         => __( 'Displays random values from the given range as conversion count in last 24 hours.', 'ibx-wpfomo' ),
							'collapsable'         => true,
							'toggle_type'         => 'field',
							'togggle_field_label' => array( 'Off', 'On' ),
							'fields'              => array(
								'conversion_analytics_min_value' => array(
									'type'     => 'number',
									'label'    => __( 'Min Value', 'ibx-wpfomo' ),
									'default'  => '100',
									'min'      => '10',
									'priority' => 110,
								),
								'conversion_analytics_max_value' => array(
									'type'     => 'number',
									'label'    => __( 'Max Value', 'ibx-wpfomo' ),
									'default'  => '300',
									'max'      => '300',
									'priority' => 120,
								),
								'conversion_analytics_title' => array(
									'type'        => 'text',
									'label'       => __( 'Title', 'ibx-wpfomo' ),
									'placeholder' => __( 'Conversions', 'ibx-wpfomo' ),
									'default'     => __( 'Conversions', 'ibx-wpfomo' ),
									'required'    => true,
									'priority'    => 140,
								),
								'conversion_analytics_msg' => array(
									'type'        => 'text',
									'label'       => __( 'Message', 'ibx-wpfomo' ),
									'placeholder' => __( 'in last 24 hours.', 'ibx-wpfomo' ),
									'default'     => __( 'in last 24 hours.', 'ibx-wpfomo' ),
									'required'    => true,
									'priority'    => 150,
								),
							),
						),
					),
				),
				'content'       => array(
					'title'    => __( 'Content', 'ibx-wpfomo' ),
					'sections' => array(
						'content_section' => array(
							'title'  => __( 'Content', 'ibx-wpfomo' ),
							'fields' => array(
								'notification_layout'    => array(
									'type'    => 'select',
									'label'   => __( 'Notification Style', 'ibx-wpfomo' ),
									'default' => 'second',
									'options' => array(
										'first'  => __( 'Highlight First Row', 'ibx-wpfomo' ),
										'second' => __( 'Highlight Second Row', 'ibx-wpfomo' ),
									),
								),
								'notification_msg'       => array(
									'type'      => 'template',
									'label'     => __( 'Notification Template', 'ibx-wpfomo' ),
									'default'   => array(
										'0' => __( '{{name}} from {{city}} signed up for', 'ibx-wpfomo' ),
										'1' => '{{title}}',
										'2' => '',
									),
									'variables' => array( '{{title}}', '{{name}}', '{{city}}', '{{state}}', '{{country}}' ),
									'sanitize'  => false,
									'priority'  => 50,
								),
								'notification_custom_form_msg' => array(
									'type'      => 'template',
									'label'     => __( 'Notification Template', 'ibx-wpfomo' ),
									'default'   => array(
										'0' => __( '{{name}} signed up for', 'ibx-wpfomo' ),
										'1' => '{{title}}',
										'2' => '{{time}}',
									),
									'variables' => array( '{{title}}', '{{name}}', '{{time}}' ),
									'sanitize'  => false,
									'priority'  => 50,
								),
								'review_template'        => array(
									'type'      => 'template',
									'label'     => __( 'Review Template', 'ibx-wpfomo' ),
									'default'   => array(
										'0' => '{{rating}}',
										'1' => '{{title}}',
										'2' => '{{name}}',
									),
									'variables' => array( '{{rating}}', '{{title}}', '{{name}}' ),
									'sanitize'  => false,
									'priority'  => 100,
								),
								'fomo_desc'              => array(
									'type'          => 'editor',
									'label'         => '',
									'placeholder'   => __( 'Content you want to display in fomo bar.', 'ibx-wpfomo' ),
									'rows'          => 3,
									'sanitize'      => false,
									'media_buttons' => false,
									'priority'      => 150,
								),
								'button_text'            => array(
									'type'     => 'text',
									'label'    => __( 'Button Text', 'ibx-wpfomo' ),
									'default'  => '',
									'priority' => 250,
								),
								'button_url'             => array(
									'type'     => 'text',
									'label'    => __( 'Button URL', 'ibx-wpfomo' ),
									'default'  => '',
									'priority' => 300,
								),
								'conversion_group'       => array(
									'type'     => 'group',
									'title'    => __( 'Conversion', 'ibx-wpfomo' ),
									'priority' => 350,
									'fields'   => array(
										'title'   => array(
											'type'    => 'text',
											'label'   => __( 'Title', 'ibx-wpfomo' ),
											'default' => '',
										),
										'name'    => array(
											'type'    => 'text',
											'label'   => __( 'Name', 'ibx-wpfomo' ),
											'default' => '',
										),
										'email'   => array(
											'type'  => 'text',
											'label' => __( 'Email Address', 'ibx-wpfomo' ),
										),
										'city'    => array(
											'type'  => 'text',
											'label' => __( 'City', 'ibx-wpfomo' ),
										),
										'state'   => array(
											'type'  => 'text',
											'label' => __( 'State', 'ibx-wpfomo' ),
										),
										'country' => array(
											'type'  => 'text',
											'label' => __( 'Country', 'ibx-wpfomo' ),
										),
										'image'   => array(
											'type'  => 'photo',
											'label' => __( 'Image', 'ibx-wpfomo' ),
											'help'  => __( 'Use this field to set custom image in this conversion.', 'ibx-wpfomo' ),
										),
										'url'     => array(
											'type'    => 'text',
											'label'   => __( 'URL', 'ibx-wpfomo' ),
											'default' => '',
										),
									),
								),
								'reviews_group'          => array(
									'type'     => 'group',
									'title'    => __( 'Review', 'ibx-wpfomo' ),
									'priority' => 400,
									'fields'   => array(
										'title'  => array(
											'type'    => 'text',
											'label'   => __( 'Title', 'ibx-wpfomo' ),
											'default' => '',
										),
										'name'   => array(
											'type'    => 'text',
											'label'   => __( 'Name', 'ibx-wpfomo' ),
											'default' => '',
										),
										'email'  => array(
											'type'  => 'text',
											'label' => __( 'Email Address', 'ibx-wpfomo' ),
										),
										'image'  => array(
											'type'  => 'photo',
											'label' => __( 'Image', 'ibx-wpfomo' ),
											'help'  => __( 'Use this field to set custom image in this review.', 'ibx-wpfomo' ),
										),
										'url'    => array(
											'type'    => 'text',
											'label'   => __( 'URL', 'ibx-wpfomo' ),
											'default' => '',
											'sanitize_custom' => 'esc_url',
										),
										'rating' => array(
											'type'    => 'select',
											'label'   => __( 'Rating', 'ibx-wpfomo' ),
											'default' => '',
											'options' => array(
												'5' => 5,
												'4' => 4,
												'3' => 3,
												'2' => 2,
												'1' => 1,
											),
										),
									),
								),
								'custom_form_entries'    => array(
									'type'  => 'button',
									'label' => __( 'Entries', 'ibx-wpfomo' ),
									'text'  => __( 'Show Entries', 'ibx-wpfomo' ),
									'url'   => IBX_WPFomo_List_Helper::get_button_url(),
								),
								'custom_form_target_url' => array(
									'type'    => 'text',
									'label'   => __( 'Link Notification to', 'ibx-wpfomo' ),
									'default' => '',
								),
								'csv_form_entries'       => array(
									'type'  => 'button',
									'label' => __( 'Entries', 'ibx-wpfomo' ),
									'text'  => __( 'Show Entries', 'ibx-wpfomo' ),
									'url'   => IBX_WPFomo_List_Helper::get_button_url( 'csv' ),
								),
							),
						),
						'countdown'       => array(
							'title'  => __( 'Countdown Timer', 'ibx-wpfomo' ),
							'fields' => array(
								'enable_countdown' => array(
									'type'     => 'checkbox',
									'label'    => __( 'Enable Countdown?', 'ibx-wpfomo' ),
									'default'  => '0',
									'sanitize' => false,
									'toggle'   => array(
										'1' => array(
											'fields' => array( 'countdown_text', 'countdown_time' ),
										),
									),
									'priority' => 50,
								),
								'countdown_text'   => array(
									'type'     => 'text',
									'label'    => __( 'Countdown Text', 'ibx-wpfomo' ),
									'priority' => 100,
								),
								'countdown_time'   => array(
									'type'     => 'time',
									'label'    => __( 'Countdown Time', 'ibx-wpfomo' ),
									'priority' => 150,
								),
							),
						),
					),
				),
				'display'       => array(
					'title'    => __( 'Display', 'ibx-wpfomo' ),
					'sections' => array(
						'image_option' => array(
							'title'       => __( 'Image', 'ibx-wpfomo' ),
							'description' => __( 'By default the notification will display the custom avatar from the email address, below settings will override this.', 'ibx-wpfomo' ),
							'fields'      => array(
								'product_img'     => array(
									'type'        => 'checkbox',
									'label'       => __( 'Display product image', 'ibx-wpfomo' ),
									'description' => __( 'It will display your product image in the notification when available.', 'ibx-wpfomo' ),
									'default'     => '0',
									'hidden'      => true,
									'sanitize'    => false,
									'priority'    => 50,
								),
								'default_img_url' => array(
									'type'        => 'photo',
									'label'       => __( 'Default Image URL', 'ibx-wpfomo' ),
									'description' => __( 'Upload an image or paste external URL of image.', 'ibx-wpfomo' ),
									'help'        => __( 'Default images are \'backup\' images for new notification. If an image is provided, it will override the default.', 'ibx-wpfomo' ),
									'priority'    => 100,
								),
								'disable_img'     => array(
									'type'        => 'checkbox',
									'label'       => __( 'Force Disable Images', 'ibx-wpfomo' ),
									'default'     => '0',
									'sanitize'    => false,
									'description' => __( 'If checked, it will not display any images in notification.', 'ibx-wpfomo' ),
									'priority'    => 150,
								),
							),
						),
						'visibility'   => array(
							'title'       => __( 'Visibility', 'ibx-wpfomo' ),
							'description' => __( 'You can set the specific targets where the notification will be rendered or be hidden.', 'ibx-wpfomo' ),
							'fields'      => array(
								'show_on'             => array(
									'type'     => 'select',
									'label'    => __( 'Show On?', 'ibx-wpfomo' ),
									'default'  => __( 'everywhere', 'ibx-wpfomo' ),
									'options'  => array(
										'everywhere' => __( 'Show everywhere', 'ibx-wpfomo' ),
										'selected'   => __( 'Show on selected', 'ibx-wpfomo' ),
										'hide'       => __( 'Hide on selected', 'ibx-wpfomo' ),
									),
									'toggle'   => array(
										'selected' => array(
											'fields' => array( 'global_locations', 'custom_locations', 'page_urls' ),
										),
										'hide'     => array(
											'fields' => array( 'global_locations', 'custom_locations', 'page_urls' ),
										),
									),
									'priority' => 50,
								),
								'global_locations'    => array(
									'type'        => 'suggest',
									'label'       => __( 'Global Locations', 'ibx-wpfomo' ),
									'placeholder' => __( 'Choose location...', 'ibx-wpfomo' ),
									'action'      => 'get_locations',
									'options'     => array(
										'type' => 'global',
									),
									'priority'    => 100,
								),
								'custom_locations'    => array(
									'type'        => 'suggest',
									'label'       => __( 'Custom Locations', 'ibx-wpfomo' ),
									'placeholder' => __( 'Choose location...', 'ibx-wpfomo' ),
									'action'      => 'get_locations',
									'options'     => array(
										'type' => 'custom',
									),
									'priority'    => 150,
								),
								'page_urls'           => array(
									'type'     => 'textarea',
									'label'    => __( 'Target by URL(s)', 'ibx-wpfomo' ),
									'default'  => '',
									'rows'     => 5,
									'help'     => __( 'Enter one location fragment per line. Use * character as a wildcard. Example: category/peace/* to target all posts in category peace.', 'ibx-wpfomo' ),
									'priority' => 200,
								),
								'visibility_display'  => array(
									'type'     => 'select',
									'label'    => __( 'Display', 'ibx-wpfomo' ),
									'default'  => 'always',
									'options'  => array(
										'always'     => __( 'Always', 'ibx-wpfomo' ),
										'logged_out' => __( 'Logged Out User', 'ibx-wpfomo' ),
										'logged_in'  => __( 'Logged In User', 'ibx-wpfomo' ),
									),
									'priority' => 250,
								),
								'visibility_visitors' => array(
									'type'     => 'select',
									'label'    => __( 'Visitors', 'ibx-wpfomo' ),
									'default'  => 'all',
									'options'  => array(
										'all'       => __( 'All Visitors', 'ibx-wpfomo' ),
										'new'       => __( 'New Visitors Only', 'ibx-wpfomo' ),
										'returning' => __( 'Returning Visitors Only', 'ibx-wpfomo' ),
									),
									'priority' => 300,
								),
							),
						),
					),
				),
				'customize'     => array(
					'title'    => __( 'Customize', 'ibx-wpfomo' ),
					'sections' => array(
						'appearance' => array(
							'title'  => __( 'Appearance', 'ibx-wpfomo' ),
							'fields' => array(
								'position'          => array(
									'type'     => 'select',
									'label'    => __( 'Positon', 'ibx-wpfomo' ),
									'default'  => 'bottom-left',
									'options'  => array(
										'bottom-left'  => __( 'Bottom Left', 'ibx-wpfomo' ),
										'bottom-right' => __( 'Bottom Right', 'ibx-wpfomo' ),
									),
									'priority' => 50,
								),
								'position_fomo_bar' => array(
									'type'     => 'select',
									'label'    => __( 'Position', 'ibx-wpfomo' ),
									'default'  => 'top',
									'options'  => array(
										'top'    => __( 'Top', 'ibx-wpfomo' ),
										'bottom' => __( 'Bottom', 'ibx-wpfomo' ),
									),
									'priority' => 60,
								),
								'sticky'            => array(
									'type'        => 'checkbox',
									'label'       => __( 'Sticky Bar?', 'ibx-wpfomo' ),
									'default'     => '0',
									'sanitize'    => false,
									'description' => __( 'If checked, this will fixed Notification Bar at top or bottom.', 'ibx-wpfomo' ),
									'priority'    => 100,
								),
								'closable'          => array(
									'type'        => 'checkbox',
									'label'       => __( 'Show "Close" button', 'ibx-wpfomo' ),
									'description' => __( 'It will display the close button at the top right corner.', 'ibx-wpfomo' ),
									'default'     => '1',
									'priority'    => 150,
								),
								'hide_mobile'       => array(
									'type'        => 'checkbox',
									'label'       => __( 'Hide on Mobile', 'ibx-wpfomo' ),
									'default'     => '0',
									'description' => __( 'It will hide the notification on mobile devices.', 'ibx-wpfomo' ),
									'priority'    => 200,
								),
							),
						),
						'timing'     => array(
							'title'       => __( 'Timing', 'ibx-wpfomo' ),
							'description' => __( 'We have optimized the timing for highest conversions with the Auto setting. However, in some instances you may want to set your own custom values.', 'ibx-wpfomo' ),
							'collapsable' => true,
							'toggle_type' => 'field',
							'fields'      => array(
								'initial_delay' => array(
									'type'        => 'number',
									'label'       => __( 'Initial Delay', 'ibx-wpfomo' ),
									'default'     => '5',
									'description' => __( 'seconds', 'ibx-wpfomo' ),
									'help'        => __( 'Initial delay of displaying notfication bar.', 'ibx-wpfomo' ),
									'priority'    => 50,
									'row_attrs'   => array(
										'data-label-notification' => __( 'Delay before 1st Notification', 'ibx-wpfomo' ),
										'data-help-notification'  => __( 'Initial delay of displaying first notification.', 'ibx-wpfomo' ),
									),
								),
								'auto_hide'     => array(
									'type'        => 'checkbox',
									'label'       => __( 'Auto Hide?', 'ibx-wpfomo' ),
									'default'     => '0',
									'description' => __( 'If checked, notification bar will be hidden after the time set below.', 'ibx-wpfomo' ),
									'priority'    => 100,
								),
								'display_time'  => array(
									'type'        => 'number',
									'label'       => __( 'Hide After', 'ibx-wpfomo' ),
									'default'     => '4',
									'description' => __( 'seconds', 'ibx-wpfomo' ),
									'help'        => __( 'Hide the Notification Bar after the given time.', 'ibx-wpfomo' ),
									'priority'    => 150,
									'row_attrs'   => array(
										'data-label-notification' => __( 'Display each Notification for', 'ibx-wpfomo' ),
										'data-help-notification'  => __( 'Hide the Notification after the given time.', 'ibx-wpfomo' ),
									),
								),
								'delay_between' => array(
									'type'        => 'number',
									'label'       => __( 'Delay between notifications', 'ibx-wpfomo' ),
									'default'     => '9',
									'description' => __( 'seconds', 'ibx-wpfomo' ),
									'help'        => __( 'Delay between each notifications.', 'ibx-wpfomo' ),
									'priority'    => 200,
								),
							),
						),
						'behaviour'  => array(
							'title'       => __( 'Behaviour', 'ibx-wpfomo' ),
							'description' => __( 'We have optimized the notification behaviour for maximum conversions. However, you can edit the settings by switching to <strong>Custom</strong> mode.', 'ibx-wpfomo' ),
							'collapsable' => true,
							'toggle_type' => 'field',
							'fields'      => array(
								'display_last'      => array(
									'type'        => 'number',
									'label'       => __( 'Display the last', 'ibx-wpfomo' ),
									'description' => __( 'conversions', 'ibx-wpfomo' ),
									'default'     => 30,
									'priority'    => 50,
								),
								'display_last_days' => array(
									'type'        => 'number',
									'label'       => __( 'Only show conversions from the last', 'ibx-wpfomo' ),
									'description' => __( 'days', 'ibx-wpfomo' ),
									'default'     => 2,
									'priority'    => 100,
								),
								// 'randomize'   => array(
								// 'type'              => 'checkbox',
								// 'label'             => __('Randomize notifications', 'ibx-wpfomo'),
								// 'description'       => __('Makes notifications seem more lifelike by randomizing them.', 'ibx-wpfomo'),
								// ),
								'loop'              => array(
									'type'        => 'checkbox',
									'label'       => __( 'Loop notification', 'ibx-wpfomo' ),
									'default'     => '1',
									'description' => __( 'Repeats the sequence of your notifications, if visitor still on page when they run out.', 'ibx-wpfomo' ),
									'priority'    => 150,
								),
								'link_target'       => array(
									'type'        => 'checkbox',
									'label'       => __( 'Open link in new tab', 'ibx-wpfomo' ),
									'default'     => '1',
									'description' => __( 'When a user clicks on the notifications, it will open the link in new tab.', 'ibx-wpfomo' ),
									'priority'    => 200,
								),
							),
						),
						'design'     => array(
							'title'       => __( 'Design', 'ibx-wpfomo' ),
							'description' => __( 'We have designed the notification for best appearance. If you would like to make some adjustments, you can set it to <strong>Custom</strong> mode.', 'ibx-wpfomo' ),
							'collapsable' => true,
							'toggle_type' => 'field',
							'fields'      => array(
								'text_color'              => array(
									'type'     => 'color',
									'label'    => __( 'Text Color', 'ibx-wpfomo' ),
									'default'  => '#000000',
									'priority' => 100,
								),
								'background_color'        => array(
									'type'     => 'color',
									'label'    => __( 'Background Color', 'ibx-wpfomo' ),
									'default'  => '#ffffff',
									'priority' => 150,
								),
								'countdown_text_color'    => array(
									'type'     => 'color',
									'label'    => __( 'Countdown Text Color', 'ibx-wpfomo' ),
									'default'  => '#000000',
									'priority' => 200,
								),
								'countdown_background_color' => array(
									'type'     => 'color',
									'label'    => __( 'Countdown Background Color', 'ibx-wpfomo' ),
									'default'  => '#eeeeee',
									'priority' => 250,
								),
								'link_color'              => array(
									'type'     => 'color',
									'label'    => __( 'Link Color', 'ibx-wpfomo' ),
									'default'  => '#000000',
									'priority' => 300,
								),
								'star_color'              => array(
									'type'     => 'color',
									'label'    => __( 'Rating Star Color', 'ibx-wpfomo' ),
									'default'  => '#000000',
									'priority' => 350,
								),
								'round_corners'           => array(
									'type'        => 'number',
									'label'       => __( 'Box Round Corners', 'ibx-wpfomo' ),
									'default'     => '0',
									'description' => 'px',
									'priority'    => 400,
								),
								'img_round_corners'       => array(
									'type'        => 'number',
									'label'       => __( 'Image Round Corners', 'ibx-wpfomo' ),
									'default'     => '100',
									'description' => 'px',
									'priority'    => 450,
								),
								'border_section'          => array(
									'type'     => 'divider',
									'text'     => __( 'Border', 'ibx-wpfomo' ),
									'priority' => 500,
								),
								'border'                  => array(
									'type'        => 'number',
									'label'       => __( 'Border Stroke', 'ibx-wpfomo' ),
									'default'     => '1',
									'description' => 'px',
									'priority'    => 550,
								),
								'border_color'            => array(
									'type'     => 'color',
									'label'    => __( 'Color', 'ibx-wpfomo' ),
									'default'  => '#dddddd',
									'priority' => 600,
								),
								'shadow_section'          => array(
									'type'     => 'divider',
									'text'     => __( 'Shadow', 'ibx-wpfomo' ),
									'priority' => 650,
								),
								'shadow_blur'             => array(
									'type'        => 'number',
									'label'       => __( 'Blur', 'ibx-wpfomo' ),
									'default'     => '25',
									'description' => 'px',
									'priority'    => 700,
								),
								'shadow_spread'           => array(
									'type'        => 'number',
									'label'       => __( 'Spread', 'ibx-wpfomo' ),
									'default'     => '0',
									'description' => 'px',
									'priority'    => 750,
								),
								'shadow_color'            => array(
									'type'     => 'color',
									'label'    => __( 'Color', 'ibx-wpfomo' ),
									'default'  => '#999999',
									'priority' => 800,
								),
								'shadow_opacity'          => array(
									'type'        => 'number',
									'label'       => __( 'Opacity', 'ibx-wpfomo' ),
									'default'     => '30',
									'description' => '%',
									'size'        => 5,
									'priority'    => 850,
								),
								'typography_section'      => array(
									'type'     => 'divider',
									'text'     => __( 'Typography', 'ibx-wpfomo' ),
									'priority' => 860,
								),
								'first_row_font_size'     => array(
									'type'        => 'number',
									'label'       => __( 'Font Size - First Row', 'ibx-wpfomo' ),
									'default'     => '13',
									'description' => 'px',
									'size'        => '5',
									'priority'    => 870,
								),
								'second_row_font_size'    => array(
									'type'        => 'number',
									'label'       => __( 'Font Size - Second Row', 'ibx-wpfomo' ),
									'default'     => '14',
									'description' => 'px',
									'size'        => '5',
									'priority'    => 871,
								),
								'button_section'          => array(
									'type'     => 'divider',
									'text'     => __( 'Button', 'ibx-wpfomo' ),
									'priority' => 900,
								),
								'button_bg_color'         => array(
									'type'     => 'color',
									'label'    => __( 'Background Color', 'ibx-wpfomo' ),
									'default'  => '#333333',
									'priority' => 950,
								),
								'button_bg_hover_color'   => array(
									'type'     => 'color',
									'label'    => __( 'Background Hover Color', 'ibx-wpfomo' ),
									'default'  => '#000000',
									'priority' => 1000,
								),
								'button_text_color'       => array(
									'type'     => 'color',
									'label'    => __( 'Text Color', 'ibx-wpfomo' ),
									'default'  => '#ffffff',
									'priority' => 1050,
								),
								'button_text_hover_color' => array(
									'type'     => 'color',
									'label'    => __( 'Text Hover Color', 'ibx-wpfomo' ),
									'default'  => '#ffffff',
									'priority' => 1100,
								),
								'button_border'           => array(
									'type'        => 'number',
									'label'       => __( 'Border Width', 'ibx-wpfomo' ),
									'default'     => '0',
									'description' => 'px',
									'priority'    => 1150,
								),
								'button_border_color'     => array(
									'type'     => 'color',
									'label'    => __( 'Border Color', 'ibx-wpfomo' ),
									'default'  => '#333333',
									'priority' => 1200,
								),
								'button_border_hover_color' => array(
									'type'     => 'color',
									'label'    => __( 'Border Hover Color', 'ibx-wpfomo' ),
									'default'  => '#000000',
									'priority' => 1250,
								),
								'button_border_radius'    => array(
									'type'        => 'number',
									'label'       => __( 'Round Corners', 'ibx-wpfomo' ),
									'default'     => '4',
									'description' => 'px',
									'priority'    => 1300,
								),
							),
						),
					),
				),
			)
		),
	);
}

function ibx_wpfomo_fomo_bar_toggle_data() {
	return array(
		'sections' => array(
			'countdown',
			'button_style',
			'timing',
		),
		'fields'   => array(
			'fomo_desc',
			'sticky',
			'button_text',
			'button_url',
			'position_fomo_bar',
			'text_color',
			'background_color',
			'countdown_text_color',
			'countdown_background_color',
			'border_section',
			'border',
			'border_color',
			'button_section',
			'button_bg_color',
			'button_bg_hover_color',
			'button_text_color',
			'button_text_hover_color',
			'button_border',
			'button_border_color',
			'button_border_hover_color',
			'button_border_radius',
			'auto_hide',
			'initial_delay',
			'display_time',
			'closable',
		),
	);
}

function ibx_wpfomo_conversion_toggle_data() {
	return array(
		'sections' => array(
			'image_option',
			'timing',
			'behaviour',
		),
		'fields'   => array(
			'conversions_source',
			'notification_layout',
			'position',
			'text_color',
			'background_color',
			'link_color',
			'border_section',
			'border',
			'border_color',
			'round_corners',
			'img_round_corners',
			'typography_section',
			'first_row_font_size',
			'second_row_font_size',
			'max_per_page',
			'delay_between',
			'random',
			'closable',
			'loop',
			'randomize',
			'link_target',
			'initial_delay',
			'display_time',
		),
	);
}

function ibx_wpfomo_reviews_toggle_data() {
	 return array(
		 'sections' => array(
			 'image_option',
			 'timing',
			 'behaviour',
		 ),
		 'fields'   => array(
			 'reviews_source',
			 'notification_layout',
			 'reviews_group',
			 'review_template',
			 'position',
			 'text_color',
			 'background_color',
			 'border_section',
			 'border',
			 'border_color',
			 'round_corners',
			 'img_round_corners',
			 'star_color',
			 'max_per_page',
			 'delay_between',
			 'random',
			 'closable',
			 'loop',
			 'randomize',
			 'link_target',
			 'initial_delay',
			 'display_time',
		 ),
	 );
}

do_action( 'ibx_wpfomo_before_metabox_load' );

MetaBox_Tabs::add_meta_box( ibx_wpfomo_metabox_args() );
