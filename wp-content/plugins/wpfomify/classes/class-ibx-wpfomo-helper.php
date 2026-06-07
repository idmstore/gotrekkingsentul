<?php
/**
 * Class for helper functions.
 *
 * @since 1.0.0
 */
class IBX_WPFomo_Helper {
	/**
     * Get parsed template HTML.
     *
     * @since 1.0.0
	 * 
     * @param mixed $template Template can be array or string.
     * @param array $tags Array of merge tags or variables.
	 * 
     * @return string
     */
	static public function get_notification_template( $template, $tags )
	{
		return self::parse_notification_template( $template, $tags );
	}

    /**
     * Replaces tags with their values in template.
     *
     * @since 1.0.0
	 * 
     * @param mixed $template Template can be array or string.
     * @param array $tags Array of merge tags or variables.
	 * 
     * @return string
     */
    static public function parse_notification_template( $template, $tags )
    {
		$html = $template;

		// If template is in array format, lets break it down and
		// make HTML markup.
		if ( is_array( $template ) ) {
			$html = '';
			for ( $i = 0; $i < count( $template ); $i++ ) {
				if ( $i == 0 ) { // Line 1
					$html .= '<span class="ibx-notification-row-first">' . $template[$i] . '</span>';
				}
				if ( $i == 1 ) { // Line 2
					$html .= '<span class="ibx-notification-popup-title ibx-notification-row-second">' . $template[$i] . '</span>';	
				}
				if ( $i == 2 ) { // Line 3
					$html .= '<span class="ibx-notification-row-third"><small>' . $template[$i] . '</small></span>';	
				}
			}
		}

		// Get all merge tags from the template html.
		preg_match_all( '/{{([^}]*)}}/', $html, $tags_in_html, PREG_PATTERN_ORDER );

		// Holds the original tags without formatting parameteres.
		$actual_tags = array();

		// Holds the tags with formatting parameteres.
		$formatted_tags = array();

		if ( ! empty( $tags_in_html ) ) {
			for ( $i = 0; $i < count( $tags_in_html[1] ); $i++ ) {
				
				$x = explode( '|', $tags_in_html[1][$i] );
				$tag_in_template = '{{' . trim( $tags_in_html[1][$i] ) . '}}';

				if ( is_array( $x ) ) {
					$actual_tag = '{{' . trim( $x[0] ) . '}}';
					if ( ! isset( $x[1] ) ) {
						$x[1] = ' ';
					}
					$actual_tags[ $actual_tag ] = trim( $x[1] );
					$formatted_tags[ $actual_tag ] = $tag_in_template;
				} else {
					$actual_tags[ $tag_in_template ] = '';
					$formatted_tags[ $tag_in_template ] = $tag_in_template;
				}
			}
		}

		// Loop through tags and convert the values in their relevant HTML.
        foreach ( $tags as $tag => $value ) {
			
			if ( isset( $actual_tags[ $tag ] ) ) {
				
				$variable = explode( ':', $actual_tags[ $tag ] );
				$formatted_value = $value;
				
				switch ( trim( $variable[0] ) ) {
					case 'bold':
						$formatted_value = '<strong>' . $value . '</strong>';
						break;
					case 'italic':
						$formatted_value = '<em>' . $value . '</em>';
						break;
					case 'color':
						$formatted_value = '<span style="color: ' . trim( $variable[1] ) . ';">' . $value . '</span>';
						break;
					case 'bold+color':
						$formatted_value = '<strong style="color: ' . trim( $variable[1] ) . ';">' . $value . '</strong>';
						break;
					case 'italic+color':
						$formatted_value = '<em style="color: ' . trim( $variable[1] ) . ';">' . $value . '</em>';
						break;
					case 'propercase':
						$formatted_value = '<span style="text-transform: capitalize;">' . $value . '</span>';
						break;
					case 'upcase':
						$formatted_value = '<span style="text-transform: uppercase;">' . $value . '</span>';
						break;
					case 'downcase':
						$formatted_value = '<span style="text-transform: lowercase;">' . $value . '</span>';
						break;
					case 'fallback':
						$tmp_val = trim( $variable[1] );
						$tmp_val = str_replace( '[', '', $tmp_val );
						$tmp_val = str_replace( ']', '', $tmp_val );
						$formatted_value = empty( $value ) ? $tmp_val : $value;
						break;
					default:
						break;
				}
				$html = str_replace( $formatted_tags[ $tag ], $formatted_value, $html );
			} else {
				if ( ! is_array( $html ) && ! is_array( $value ) ) {
					$html = str_replace( $tag, $value, $html );
				}
			}
        }

        $html = str_replace( '\\', '', $html );

        return $html;
    }

	/**
     * Get time HTML for notifications.
     *
     * @since 1.0
	 * 
	 * @uses human_time_diff to convert time in human readable format.
	 * 
     * @return string
     */
    static public function get_timeago_html( $time = false )
    {
        if ( ! $time ) {
            return;
        }

		$time 	= human_time_diff( strtotime($time), current_time('timestamp') );
		$ago 	= self::get_ago_translation();
        
        ob_start();
        ?>
        <small><?php echo esc_html( $time ) . ' ' . $ago ?></small>
        <?php
        $time_ago = ob_get_clean();

        return $time_ago;
	}
	
	/**
     * Get translated version of "Someone" from settings.
     *
     * @since 2.0
	 * 
     * @return string
     */
	static public function get_someone_translation()
	{
		// Get field value from settings.
		$text = IBX_WPFomo_Admin::get_settings( 'translate_someone' );

		if ( ! $text || empty( $text ) ) {
			return __( 'Someone', 'ibx-wpfomo' );
		}

		return esc_attr( $text );
	}

	/**
     * Get translated version of "ago" from settings.
     *
     * @since 2.0
	 * 
     * @return string
     */
	static public function get_ago_translation()
	{
		// Get field value from settings.
		$text = IBX_WPFomo_Admin::get_settings( 'translate_ago' );		
		if ( ! $text || empty( $text ) ) {
			return esc_html__( 'ago', 'ibx-wpfomo' );
		}
		else if( $text == "-") {
			return "";
		}

		return esc_attr( $text );
	}

    /**
     * Fetch image from Gravatar.
     *
     * @since 1.0.0
	 * 
     * @param string $email
     * @param string $default_img
	 * 
     * @return string
     */
    static public function get_gravatar_image( $email = '', $default_img = '' )
    {
        if ( ! empty( $email ) ) {
            $email 			= strtolower( trim( $email ) );
            $gravtar_md5 	= md5( $email );
            $gravatar_img 	= 'https://www.gravatar.com/avatar/' . $gravtar_md5;
			
			if ( ! empty( $default_img ) ) {
                $gravatar_img .= '?d=' . urlencode( $default_img );
			}
			
            return $gravatar_img;
        }

        return $default_img;
    }

    /**
     * Get rating stars html.
     *
     * @since 1.0.0
	 * 
     * @param int $rating
	 * 
     * @return string
     */
    static public function get_rating_stars( $rating = '' )
    {
        if ( ! $rating || empty( $rating ) ) {
            return;
        }

        $stars = '';

        for ( $i = 0; $i < $rating; $i++ ) {
            $stars .= '<span>&#9734</span>';
        }

        return $stars;
    }

    /**
     * Get fomo types.
     *
     * @since 1.0.0
	 * 
     * @param string $type
	 * 
     * @return string|array
     */
    static public function get_notification_types( $type = '' )
    {
        $types = apply_filters( 'ibx_wpfomo_types', array(
            'fomo_bar'      => __('Notification Bar', 'ibx-wpfomo'),
            'conversion'    => __('Recent Conversions', 'ibx-wpfomo'),
            'reviews'       => __('Reviews', 'ibx-wpfomo')
        ) );

        if ( isset( $types[ $type ] ) ) {
            return $types[ $type ];
        }

        return $types;
	}
	
	static public function get_default_conversion_source()
	{
		$source = 'custom';

		if ( class_exists( 'WooCommerce' ) ) {
			$source = 'woocommerce';
		}
		elseif ( class_exists( 'Easy_Digital_Downloads' ) ) {
			$source = 'edd';
		}
		elseif ( class_exists( 'Give' ) ) {
			$source = 'give';
		}
		elseif ( class_exists( 'GFForms' ) ) {
			$source = 'gravity-forms';
		}
		else {
			$source = 'custom';
		}
		
		return $source;
	}

	static public function get_default_reviews_source()
	{
		$source = 'custom';

		if ( class_exists( 'WooCommerce' ) ) {
			$source = 'woocommerce';
		}		
		else {
			$source = 'custom';
		}
		
		return $source;
	}
	/**
     * Renders CSS box-shadow by using the variables.
     *
	 * @since 1.0.0
	 *
     * @param string $horizontal
     * @param string $vertical
     * @param string $blur
     * @param string $spread
	 * @param string $color
	 *
     * @return string
     */
    static public function render_box_shadow_css( $horizontal = '0px', $vertical = '0px', $blur = '0px', $spread = '0px', $color = '#666' )
    {
        ob_start();
        ?>
        -webkit-box-shadow: <?php echo $horizontal; ?> <?php echo $vertical; ?> <?php echo $blur; ?> <?php echo $spread; ?> <?php echo $color; ?>;
        -moz-box-shadow: <?php echo $horizontal; ?> <?php echo $vertical; ?> <?php echo $blur; ?> <?php echo $spread; ?> <?php echo $color; ?>;
        -o-box-shadow: <?php echo $horizontal; ?> <?php echo $vertical; ?> <?php echo $blur; ?> <?php echo $spread; ?> <?php echo $color; ?>;
        box-shadow: <?php echo $horizontal; ?> <?php echo $vertical; ?> <?php echo $blur; ?> <?php echo $spread; ?> <?php echo $color; ?>;
        <?php

        return ob_get_clean();
    }

    /**
     * Convert hex color value to RGBA.
     *
	 * @since 1.0.0
	 *
     * @param string $hex
     * @param integer|float $opacity
	 *
     * @return string
     */
    static public function hex2rgba( $hex, $opacity )
    {
    	$hex = str_replace( '#', '', $hex );

    	if ( strlen($hex) == 3 ) {
    		$r = hexdec(substr($hex,0,1).substr($hex,0,1));
    		$g = hexdec(substr($hex,1,1).substr($hex,1,1));
    		$b = hexdec(substr($hex,2,1).substr($hex,2,1));
    	} else {
    		$r = hexdec(substr($hex,0,2));
    		$g = hexdec(substr($hex,2,2));
    		$b = hexdec(substr($hex,4,2));
    	}
    	$rgba = array($r, $g, $b, $opacity);

    	return 'rgba(' . implode(', ', $rgba) . ')';
    }

	/**
     * Generate API key.
     *
	 * @since 1.0.0
	 *
     * @return string
     */
    static public function api_key()
    {
        return md5( home_url() );
	}
	
	/**
     * Displayes saved metadata for a meta key of the post.
     *
	 * @since 1.0.0
	 *
	 * @param string $key
	 *
     * @return string
     */
	static public function display_saved_log( $key )
	{
		if ( isset( $_GET['post'] ) && isset( $_GET['saved_log'] ) ) {
			$post_id = $_GET['post'];
			echo '<div class="notice notice-warning"><pre>';
			print_r( IBX_WPFomo_Admin::get_post_meta( $post_id, $key ) );
			echo '</pre></div>';
		}
	}

	static public function get_client_ip() {
		$ipaddress = '';
		if (getenv('HTTP_CLIENT_IP'))
			$ipaddress = getenv('HTTP_CLIENT_IP');
		else if(getenv('HTTP_X_FORWARDED_FOR'))
			$ipaddress = getenv('HTTP_X_FORWARDED_FOR');
		else if(getenv('HTTP_X_FORWARDED'))
			$ipaddress = getenv('HTTP_X_FORWARDED');
		else if(getenv('HTTP_FORWARDED_FOR'))
			$ipaddress = getenv('HTTP_FORWARDED_FOR');
		else if(getenv('HTTP_FORWARDED'))
		   $ipaddress = getenv('HTTP_FORWARDED');
		else if(getenv('REMOTE_ADDR'))
			$ipaddress = getenv('REMOTE_ADDR');
		else
			$ipaddress = 'UNKNOWN';


		if ( ! empty( $ipaddress ) && 'UNKNOWN' != $ipaddress ) {
			$ipaddress = explode( ',', $ipaddress );
			if ( is_array( $ipaddress ) ) {
				$ipaddress = trim( $ipaddress[0] );
			}
		}
		return $ipaddress;
	}

	/**
	 * Get client location from IP address.
	 *
	 * @since 2.0
	 * @param string $ip_address
	 * @return array
	 */
	public static function get_location_from_ip( $ip_address ) {
		$return_data         = array();
		$return_data['city'] = $return_data['state'] = $return_data['country'] = '';
		if ( ! empty( $ip_address ) ) {
			$geo_plugin_url   = 'http://www.geoplugin.net/php.gp?ip=' . $ip_address;
			$addr_details_arr = unserialize( file_get_contents( $geo_plugin_url ) );

			$city = $addr_details_arr['geoplugin_city'];

			$region = $addr_details_arr['geoplugin_regionName'];

			$country = $addr_details_arr['geoplugin_countryName'];

			if ( ! $city ) {
				$city = '';
			}
			if ( ! $region ) {
				$region = '';
			}
			if ( ! $country ) {
				$country = '';
			}

			$return_data['city']    = $city;
			$return_data['state']   = $region;
			$return_data['country'] = $country;
		}
		return $return_data;
	}
}
