<?php
/**
 * Handles logic for AJAX operations.
 *
 * @since 1.0.0
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'IBX_WPFomo_Ajax' ) ) {

	class IBX_WPFomo_Ajax {
		/**
		 * Primary class constructor.
		 *
		 * @since 1.0.0
		 * @return void
		 */
		public function __construct() {
			add_action( 'wp_ajax_nopriv_ibx_wpfomo_get_conversions', array( $this, 'get_conversions' ) );
			add_action( 'wp_ajax_ibx_wpfomo_get_conversions', array( $this, 'get_conversions' ) );
			add_action( 'wp_ajax_ibx_wpfomo_toggle_status', array( $this, 'toggle_status' ) );
			add_action( 'wp_ajax_ibx_wpfomo_parse_custom_form_from_url', array( $this, 'parse_custom_form_from_url' ) );
			add_action( 'wp_ajax_ibx_wpfomo_save_custom_form_data', array( $this, 'save_custom_form_data' ) );
			add_action( 'wp_ajax_nopriv_ibx_wpfomo_save_custom_form_data', array( $this, 'save_custom_form_data' ) );
			add_action('wp_ajax_ibx_wpfomo_upload_file', array( $this, 'upload_file' ));
		}

		public function ajax_headers() {
			send_origin_headers();
			@header( 'Content-Type: text/html; charset=' . get_option( 'blog_charset' ) );
			@header( 'X-Robots-Tag: noindex' );
			send_nosniff_header();
			nocache_headers();
			status_header( 200 );
		}

		/**
		 * Get conversions.
		 *
		 * @since 1.0.0
		 */
		public function get_conversions() {
			 self::ajax_headers();

			if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'ibx_fomo_conversion_nonce_front' ) ) {
				return;
			}
			if ( ! isset( $_POST['ids'] ) || empty( $_POST['ids'] ) || ! is_array( $_POST['ids'] ) ) {
				return;
			}

			// get cache duration from settings.
			$cache_duration = IBX_WPFomo_Admin::get_settings( 'cache_duration' );
			if ( ! $cache_duration || empty( $cache_duration ) ) {
				$cache_duration = 45;
			}

			$ids  = $_POST['ids'];
			$data = array();

			foreach ( $ids as $id ) {
				$settings       = MetaBox_Tabs::get_metabox_settings( $id );
				$data['config'] = array(
					'id'               => $id,
					'initial_delay'    => ! empty( $settings->initial_delay ) ? $settings->initial_delay * 1000 : 0,
					'display_duration' => ! empty( $settings->display_time ) ? $settings->display_time * 1000 : 0,
					'delay_each'       => ! empty( $settings->delay_between ) ? $settings->delay_between * 1000 : 0,
					'loop'             => absint( $settings->loop ),
					'randomize'        => isset( $settings->randomize ) ? absint( $settings->randomize ) : 0,
				);

				if ( 'conversion' === $settings->type ) {
					$data['config']['source'] = $settings->conversions_source;
				}

				$display_page_analytics = 0;
				$display_conversion_analytics = 0;

				if ( isset( $settings->mbt_section_toggle ) && is_array( $settings->mbt_section_toggle ) ) {
					if ( isset( $settings->mbt_section_toggle['page_analytics'] ) && $settings->mbt_section_toggle['page_analytics'] ) {
						$display_page_analytics = 1;
					}
					if ( isset( $settings->mbt_section_toggle['conversion_analytics'] ) && $settings->mbt_section_toggle['conversion_analytics'] ) {
						$display_conversion_analytics = 1;
					}
				}

				$page_analytics_min_value       = isset( $settings->page_analytics_min_value ) ? absint( $settings->page_analytics_min_value ) : 0;
				$page_analytics_max_value       = isset( $settings->page_analytics_max_value ) ? absint( $settings->page_analytics_max_value ) : 0;
				$conversion_analytics_min_value = isset( $settings->conversion_analytics_min_value ) ? absint( $settings->conversion_analytics_min_value ) : 0;
				$conversion_analytics_max_value = isset( $settings->conversion_analytics_max_value ) ? absint( $settings->conversion_analytics_max_value ) : 0;

				if ( $display_conversion_analytics ) {
					// Get any existing copy of our transient data.
					if ( false === ( $conversion_count = get_transient( '_ibx_wpfomo_conversion_count_' . $id ) ) ) {
						// It wasn't there, so regenerate the data and save the transient.
						$conversion_count = random_int( $conversion_analytics_min_value, $conversion_analytics_max_value );
						set_transient( '_ibx_wpfomo_conversion_count_' . $id, $conversion_count, 24 * HOUR_IN_SECONDS );
					}
				}

				if ( $display_page_analytics ) {
					if ( false === ( $visitor_count = get_transient( '_ibx_wpfomo_page_count_' . $id ) ) ) {
						$visitor_count = random_int( $page_analytics_min_value, $page_analytics_max_value );
						set_transient( '_ibx_wpfomo_page_count_' . $id, $visitor_count, ( $cache_duration / 60 ) * HOUR_IN_SECONDS );
					}
				}

				ob_start();
				include IBX_WPFOMO_DIR . 'includes/frontend-notification.php';
				$content = ob_get_clean();

				$data['content'] = $content;
			}

			echo json_encode( $data );
			die;
		}

		/**
		 * Toggle notification status - active/inactive from post columns.
		 *
		 * @since 1.0.0
		 */
		public function toggle_status() {
			self::ajax_headers();

			$error = false;

			if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'ibx_wpfomo_toggle_status' ) ) {
				$error = true;
			}

			if ( ! isset( $_POST['post_id'] ) || empty( $_POST['post_id'] ) || ! absint( $_POST['post_id'] ) ) {
				$error = true;
			}

			if ( $error ) {
				_e( 'There is an error updating status.', 'ibx-wpfomo' );
				die();
			}

			$post_id = absint( $_POST['post_id'] );
			$status  = $_POST['status'] == 'active' ? '1' : '0';

			update_post_meta( $post_id, 'ibx_wpfomo_active_check', $status );

			echo 'success';
			die();
		}

		/**
		 * Parse form from url.
		 *
		 * @since 1.0.0
		 */
		public function parse_custom_form_from_url() {
			self::ajax_headers();

			$error = false;

			if ( ! isset( $_POST['ibx_wpfomo_custom_form_url'] ) || empty( $_POST['ibx_wpfomo_custom_form_url'] ) ) {
				$error = true;
			}
			if ( $error ) {
				echo __( 'There is an error getting form details.', 'ibx-wpfomo' );
				die();
			}
			$ibx_wpfomo_custom_form_url = $_POST['ibx_wpfomo_custom_form_url'];
			// IBX_WPFomo_Form_Parser::parse_dom( $ibx_wpfomo_custom_form_url );
			echo json_encode( IBX_WPFomo_Form_Parser::parse_forms( $ibx_wpfomo_custom_form_url ) );
			die();
		}

		/**
		 * Parse form from url.
		 *
		 * @since 1.0.0
		 */
		public function save_custom_form_data() {
			self::ajax_headers();
			// echo json_encode($_POST);
			$custom_form_data = $_POST['ibx_wpfomo_custom_form_data'];

			$post_id                = $_POST['post_id'];
			$form_name              = $custom_form_data['form_key'];
			$form_src_url           = $custom_form_data['form_src_url'];
			$form_src_conversion_id = $custom_form_data['form_src_conversion_id'];
			$form_email_select      = $custom_form_data['custom_form_email_select'];
			$form_name_select       = $custom_form_data['custom_form_name_select'];
			$form_title             = $custom_form_data['custom_form_title'];
			$name                   = $email = $gravatar_url = '';

			// get fields mapping.
			foreach ( $custom_form_data['form_data'] as $key => $value ) {
				if ( ! empty( $form_email_select ) ) {
					if ( $value['field_name'] === $form_email_select ) {
						$email        = trim( $value['field_value'] );
						$email        = strtolower( $email ); // "myemailaddress@example.com"
						$gravatar_url = 'https://www.gravatar.com/avatar/' . md5( $email );

					}
				}

				if ( ! empty( $form_name_select ) ) {
					if ( $value['field_name'] === $form_name_select ) {
						$name = $value['field_value'];
					}
				}
			}

			$error = false;

			if ( ! isset( $_POST['ibx_wpfomo_custom_form_data'] ) || empty( $_POST['ibx_wpfomo_custom_form_data'] ) ) {
				$error = true;
			}
			if ( $error ) {
				// echo __( 'There is an error getting form details.', 'ibx-wpfomo' );
				echo 0;
				die();
			}
			$ip       = IBX_WPFomo_Conversion::get_client_ip();
			$location = IBX_WPFomo_Conversion::get_location_from_ip( $ip );

			$conversions = array(
				'post_id'    => $form_src_conversion_id, // post id for conversation.
				'name'       => $name,
				'email'      => $email,
				'city'       => $location['city'],
				'state'      => $location['state'],
				'country'    => $location['country'],
				'image_url'  => $gravatar_url,
				'url'        => $form_src_url,
				'title'      => $form_title,
				'time'       => current_time( 'mysql' ),
				'src'        => $form_name,
				'ip_address' => $ip,
			);

			IBX_WPFomo_Conversion::save_conversion_data( $conversions );
			die();
		}

		/**
		 * Upload File.
		 *
		 * @since 1.0.0
		 */
		public function upload_file() {
			self::ajax_headers();			
			$response = array();        	
			$error = false;

			if ( ! isset( $_POST['action'] ) || empty( $_POST['action'] ) || ! isset( $_POST['post_id'] ) || empty( $_POST['post_id'] ) ) {
				$error = true;
			}
			else if ( ! isset( $_FILES ) || empty( $_FILES ) ) {
				$error = true;
			}
			else {
				$post_id = $_POST['post_id'];
				$filename = $_FILES['file']['name'];				
				$ext = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );
				$file = array();

				if ( ! is_uploaded_file( $_FILES['file']['tmp_name'] ) ) {
					$error = true;
				} else {
					$file = $_FILES;
				}

				if ( empty( $file ) ) {
					$error = true;
				}

				if ( ! $error ) {
					$response['success'] = true;
					$response['success_msg'] = __('File uploaded successfully. Please map the fields below.', 'ibx-wpfomo');

					if ( ( $handle = fopen( $file['file']['tmp_name'], 'r' ) ) !== false ) {												
						$i = 0;
						$csv = array();

						while ( ( $row = fgetcsv( $handle ) ) !== false ) {
							//$row is an array of the csv elements
							if ( $i == 0 ){
								$response['file_columns'] = $row;
							}								
							$csv[] = $row;
							$i++;							
						}
						
						update_post_meta( $post_id, 'ibx_wpfomo_csv_file_data', $csv );
						fclose( $handle );
					}					
				}										
			}
			
			if ( $error ) {
				$response['error'] = true;
				$response['error_msg'] = __('There is an error uploading file.'.@$file['error'], 'ibx-wpfomo');
			}

			@unlink( $_FILES['file']['tmp_name'] );

			echo json_encode( $response );
			die();
		}
		
	}

	$ibx_wpfomo_ajax = new IBX_WPFomo_Ajax();
}
