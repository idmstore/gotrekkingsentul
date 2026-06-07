<?php

if ( ! empty( $value['email'] ) && in_array( $value['email'], $exclude_emails ) ) {
	$img = $default_img;
} else {
	if ( isset( $value['image'] ) && isset( $value['image']['url'] ) && ! empty( $value['image']['url'] ) ) {
		$img = $value['image']['url'];
	}
	elseif ( ! empty( $value['email'] ) ) {
		$img = get_avatar_url( $value['email'], array( 'default' => $default_img ) );
	}
	else {
		$img = $default_img;
	}
}

if ( ( isset($analytics_type) && $analytics_type === 'page' ) && isset( $visitor_count ) ) {
	$img = IBX_WPFOMO_URL . 'assets/img/page-analytics.png';
}

if ( ( isset($analytics_type) && $analytics_type === 'conversion' ) && isset( $conversion_count ) ) {
	$img = IBX_WPFOMO_URL . 'assets/img/conversion-analytics.png';
}

$img = apply_filters( 'ibx_wpfomo_notification_image_url', $img );

if ( empty( $img ) ) {
	$img = IBX_WPFOMO_URL . 'assets/img/placeholder-300x300.png';
}

if ( ! empty( $img ) ) : ?>
	<div class="ibx-notification-popup-img">
		<img src="<?php echo $img; ?>" alt="" />
	</div>
<?php endif; ?>