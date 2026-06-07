<?php
/**
 * Class for Freemius helper functions.
 *
 * @since 2.0.0
 */
class IBX_WPFomo_Freemius_Helper {


	/**
	 * Holds the message.
	 *
	 * @since 2.0
	 * @var string $FS_API_SCOPE
	 */
	public static $FS_API_SCOPE = 'store';

	/**
	 * Holds the message type.
	 *
	 * @since 2.0
	 * @var string $FS_API_STORE_ID
	 */
	public static $FS_API_STORE_ID = '';

	/**
	 * Holds the message type.
	 *
	 * @since 2.0
	 * @var string $FS_API_PUBLIC_KEY
	 */
	public static $FS_API_PUBLIC_KEY = '';

	/**
	 * Holds the message type.
	 *
	 * @since 2.0
	 * @var string $FS_API_SECRET_KEY
	 */
	public static $FS_API_SECRET_KEY = '';

	/**
	 * Holds the message type.
	 *
	 * @since 2.0
	 * @var string $FS_API_SANDBOX
	 */
	public static $FS_API_SANDBOX = false;

	/**
	 * Holds the message type.
	 *
	 * @since 2.0
	 * @var string $api
	 */
	public static $api;


	/**
	 * Load the plugin.
	 *
	 * @since 2.0
	 * @param string $FS_API_STORE_ID
	 * @param string $FS_API_PUBLIC_KEY
	 * @param string $FS_API_SECRET_KEY
	 * @return object
	 */
	public static function get_api( $FS_API_STORE_ID = '', $FS_API_PUBLIC_KEY = '', $FS_API_SECRET_KEY = '' ) {
		if ( self::$api ) {
			return self::$api;
		}
		if ( ! class_exists( 'Freemius_Api' ) ) {
			self::load_files();
		}

		if ( empty( $FS_API_STORE_ID ) ) {
			$FS_API_STORE_ID = IBX_WPFomo_Admin::get_settings( 'freemius_store_id' );
		}

		if ( empty( $FS_API_PUBLIC_KEY ) ) {
			$FS_API_PUBLIC_KEY = IBX_WPFomo_Admin::get_settings( 'freemius_public_key' );
		}

		if ( empty( $FS_API_SECRET_KEY ) ) {
			$FS_API_SECRET_KEY = IBX_WPFomo_Admin::get_settings( 'freemius_secret_key' );

		}

		self::$api = new Freemius_Api( self::$FS_API_SCOPE, $FS_API_STORE_ID, $FS_API_PUBLIC_KEY, $FS_API_SECRET_KEY, self::$FS_API_SANDBOX );

		return self::$api;
	}

	/**
	 * connect and test.
	 *
	 * @since 2.0
	 * @return array
	 */
	public static function connect( $FS_API_STORE_ID = '', $FS_API_PUBLIC_KEY = '', $FS_API_SECRET_KEY = '' ) {
		self::get_api( $FS_API_STORE_ID, $FS_API_PUBLIC_KEY, $FS_API_SECRET_KEY );

		return self::test();
	}

	/**
	 * test connection.
	 *
	 * @since 2.0
	 * @return array
	 */
	public static function test() {
		$result = array();
		if ( self::get_api()->Test() ) {
			$result = self::get_plugins();
			update_option( 'ibx_wpfomo_freemius_plugins', $result->plugins );
		}
		return $result;
	}

	/**
	 * Loads includes.
	 *
	 * @since 2.0
	 * @return void
	 */
	public static function load_files() {
		require_once IBX_WPFOMO_FREEMIUS_DIR . 'vendor/freemius/FreemiusBase.php';
		require_once IBX_WPFOMO_FREEMIUS_DIR . 'vendor/freemius/Freemius.php';
	}

	/**
	 * get plugin list.
	 *
	 * @since 2.0
	 * @return array
	 */
	public static function get_plugins() {
		$result = self::get_api()->Api( '/plugins.json' );		
		return $result;
	}

	/**
	 * is plugin active.
	 *
	 * @since 2.0
	 * @return array
	 */
	public static function is_plugin_active($id) {
		$result = self::get_api()->Api( '/plugins/'.$id.'/is_active.json?is_update=false' );
		
		return ( is_array( $result ) && isset( $result['is_active'] ) ) ? $result['is_active'] : false;
	}

	/**
	 * filter plugin result.
	 *
	 * @since 2.0
	 * @return array
	 */
	public static function filter_plugins($plugin_list) {
		$result = array('plugins' => array());

		foreach ( $plugin_list["plugins"] as $plugin ) {
			if ( self::is_plugin_active( $plugin->id ) ) {
				$result['plugins'][] = $plugin;
			}
		}

		return $result;
	}

	/**
	 * get purchases conversions.
	 *
	 * @since 2.0
	 * @param string $plugin_ids
	 * @param string $limit
	 * @return array
	 */
	public static function get_purchases_conversions( $plugin_ids = array(), $limit = '30' ) {
		$return_data = array();
		// $query = "/purchases.json?is_sandbox=true&plugin_ids=311,764";
		$query = '/purchases.json';

		if ( $limit !== '' ) {
			$query .= '?count=' . $limit;
		}

		if ( !empty ( $plugin_ids ) ) {			
			$query .= '&plugin_ids=' . implode(',', $plugin_ids);
		}
		else {
			
			$plugins = get_option( 'ibx_wpfomo_freemius_plugins' );
			
			$ids  = array();

			if ( is_array( $plugins ) && ! empty( $plugins ) ) {
				foreach ( $plugins as $plugin ) {
					$ids[] = $plugin->id;
				}
				if ( ! empty( $ids ) ) {
					$query .= '&plugin_ids=' . implode(',', $ids);
				}
				
			}
		}

		// if ( self::$FS_API_SANDBOX === true ) {
		//	$query .= '&is_sandbox=true';
		// }
		
		$result = self::get_api()->Api( $query );		
		if ( isset( $result->purchases ) ) {
			$purchase_data = json_decode( json_encode( $result->purchases ), true );
			foreach ( $purchase_data as $key => $purchase ) {
				$name = '';
				if ( ! empty( $purchase['user_first_name'] ) && ! empty( $purchase['user_last_name'] ) ) {
					$name = $purchase['user_first_name'] . ' ' . $purchase['user_last_name'];
				} elseif ( ! empty( $purchase['user_first_name'] ) ) {
					$name = $purchase['user_first_name'];
				} elseif ( ! empty( $purchase['user_last_name'] ) ) {
					$name = $purchase['user_last_name'];
				} else {
					$name = IBX_WPFomo_Helper::get_someone_translation();
				}				
				$ip_address = $purchase['payment_ip'];
				$location = IBX_WPFomo_Helper::get_location_from_ip( $ip_address );

				$return_data[ $key ]['title']        = $purchase['product_title'];
				$return_data[ $key ]['name']         = $name;
				$return_data[ $key ]['email']        = $purchase['user_email'];
				$return_data[ $key ]['plan']		 = $purchase['plan_title'];
				$return_data[ $key ]['city']         = $location['city'];
				$return_data[ $key ]['state']        = $location['state'];
				$return_data[ $key ]['country']      = $location['country'];
				$return_data[ $key ]['image']['url'] = $purchase['product_icon'];
				$return_data[ $key ]['url']          = $purchase['product_url'];
				$return_data[ $key ]['time']         = $purchase['created'];
			}
		}

		$return_data = apply_filters('ibx_wpfomo_freemius_get_purchases_conversions', $return_data);		
		return $return_data;
	}

}