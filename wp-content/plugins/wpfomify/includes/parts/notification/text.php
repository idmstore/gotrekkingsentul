<?php
	$tags = array();
	$title = '';

	if ( ! empty( $value['title'] ) && ! is_array( $template ) ) {
		$title = '<span class="ibx-notification-popup-title">' . $value['title'] . '</span>';
	}

	foreach ( $value as $tag => $val ) {
		$tags[ '{{' . $tag . '}}' ] = $val;
		if ( $tag == 'title' && ! empty( $title ) ) {
			$tags[ '{{' . $tag . '}}' ] = $title;
		}
	}

	if ( 'conversion' == $type ) {
		if ( ! empty( $value['email'] ) && in_array( $value['email'], $exclude_emails ) ) {
			$tags[ '{{name}}' ] = IBX_WPFomo_Helper::get_someone_translation();
		}
	}

	if ( 'reviews' == $type ) {

		$rating = '';
		
		$review_name = '<span class="ibx-notification-popup-review-name">' . $value['name'] . '</span>';

		if ( isset( $value['rating'] ) && $value['rating'] != '' ) {
			$stars = IBX_WPFomo_Helper::get_rating_stars( $value['rating'] );
			$rating = '<div class="ibx-notification-popup-rating">' . $stars . '</div>';
		}

		$tags[ '{{name}}' ] = $review_name;
		$tags[ '{{rating}}' ] = $rating;
	}

	do_action( 'ibx_wpfomo_notification_content', $settings );

	echo IBX_WPFomo_Helper::get_notification_template( $template, $tags );
?>