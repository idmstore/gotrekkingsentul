<?php
	$type              = $settings->type;
	$layout            = isset( $settings->notification_layout ) ? $settings->notification_layout : 'second';
	$hide_on_mobile    = ( $settings->hide_mobile ) ? true : false;
	$is_closable_popup = $settings->closable;
	$position          = $settings->position;
	$fields_data       = array();
	$classes           = '';
	$default_img       = '';
	$img               = '';
	$sequence          = 0;
	$template          = '';
	$exclude_emails    = IBX_WPFomo_Admin::get_settings( 'exclude_emails' );
	$display_last      = $settings->display_last;
	$display_last_days = $settings->display_last_days;


if ( $exclude_emails && ! empty( $exclude_emails ) ) {
	$exclude_emails = explode( "\n", $exclude_emails );
} else {
	$exclude_emails = array();
}

if ( 'conversion' == $type ) {

	if ( 'custom' == $settings->conversions_source && '' != $settings->conversion_group ) {

		$fields_data['fields']   = $settings->conversion_group;
		$fields_data['template'] = $settings->notification_msg;
	}
	if ( 'custom_form_url' == $settings->conversions_source ) {
		$where_condition = '';
		$limit_condition = '';

		if ( ! empty( $display_last ) ) {
			$limit_condition = ' LIMIT ' . $display_last;
		}
		if ( ! empty( $display_last_days ) ) {
			$where_condition = ' AND src NOT IN ("csv") AND time >= ( CURDATE() - INTERVAL ' . $display_last_days . ' DAY ) ';
		}
		$order_by              = '';
		$conversion_data       = IBX_WPFomo_Conversion::get_conversion_data( $id, $where_condition, $order_by, $limit_condition );
		$fields_data['fields'] = $conversion_data;
		$fields_data['template'] = $settings->notification_custom_form_msg;
	}
	
	if ( 'import_csv' == $settings->conversions_source ) {
		$where_condition = '';
		$limit_condition = '';

		if ( ! empty( $display_last ) ) {
			$limit_condition = ' LIMIT ' . $display_last;
		}
		if ( ! empty( $display_last_days ) ) {
			$where_condition = ' AND src IN ("csv") AND time >= ( CURDATE() - INTERVAL ' . $display_last_days . ' DAY ) ';
		}
		$order_by = '';
		$conversion_data       = IBX_WPFomo_Conversion::get_conversion_data( $id, $where_condition, $order_by, $limit_condition );
		$fields_data['fields'] = $conversion_data;
		$fields_data['template'] = $settings->notification_msg;
	}	

	$fields_data = apply_filters( 'ibx_wpfomo_conversion_data', $fields_data, $settings );	
	
	$classes     = ' ibx-notification-popup-conversion';
} elseif ( 'reviews' == $type ) {
	if ( 'custom' === $settings->reviews_source ) {
		if ( '' != $settings->reviews_group ) {
			$fields_data['fields']   = $settings->reviews_group;
			$fields_data['template'] = $settings->review_template;
		}
	} elseif ( 'woocommerce' === $settings->reviews_source ) {
		$fields_data['template'] = $settings->woo_review_template;
	}

	$fields_data = apply_filters( 'ibx_wpfomo_reviews_data', $fields_data, $settings );

	$classes = ' ibx-notification-popup-review';
}

	$classes .= ' ibx-notification-' . $position;

	$classes .= ' ibx-notification-layout-' . $layout;

if ( $hide_on_mobile ) {
	$classes .= ' ibx-notification-hide-mobile';
}
if ( $is_closable_popup ) {
	$classes .= ' ibx-notification-closable';
}

if ( isset( $settings->default_img_url ) && isset( $settings->default_img_url['url'] ) ) {
	$default_img = $settings->default_img_url['url'];
}

if ( isset( $fields_data['template'] ) && ! empty( $fields_data['template'] ) ) {
	$template = $fields_data['template'];
}
?>
<?php
if ( isset( $fields_data['fields'] ) && ! empty( $fields_data['fields'] ) ) {
	foreach ( $fields_data['fields'] as $key => $value ) {
		if ( empty( $template ) && isset( $value['template'] ) && ! empty( $value['template'] ) ) {
			$template = $value['template'];
		}
		?>

	<div class="ibx-notification-popup notification-animate ibx-notification-popup-<?php echo $id; ?><?php echo $classes; ?>" id="ibx-notification-popup-<?php echo $id; ?>" data-popup-id="<?php echo $id; ?>" data-sequence="<?php echo $sequence; ?>">
		<div class="ibx-notification-popup-wrapper">

			<?php if ( $is_closable_popup ) : ?>
				<p class="ibx-notification-popup-close" title="<?php esc_html_e( 'Close', 'ibx-wpfomo' ); ?>">×</p>
			<?php endif; ?>

			<div class="ibx-notification-popup-content">
				<?php
				if ( ! $settings->disable_img ) :
					include IBX_WPFOMO_DIR . 'includes/parts/notification/image.php';
				endif;
				?>

				<div class="ibx-notification-popup-text">
					<?php include IBX_WPFOMO_DIR . 'includes/parts/notification/text.php'; ?>
					<?php include IBX_WPFOMO_DIR . 'includes/parts/notification/branding.php'; ?>
				</div>

				<?php include IBX_WPFOMO_DIR . 'includes/parts/notification/link.php'; ?>
			</div>
		</div>
	</div>
		<?php $sequence++;
	}
}

// code for displaying page analytics.
if ( isset( $visitor_count ) ) {
	$analytics_title = $settings->page_analytics_title;
	$analytics_text  = $settings->page_analytics_msg;
	$analytics_count = $visitor_count;
	$analytics_type  = 'page';
	if ( $display_page_analytics && isset( $analytics_count ) && $analytics_count > 0 ) {
		include IBX_WPFOMO_DIR . 'includes/frontend-notification-analytics.php';
		$sequence ++;
	}
}

// code for displaying conversion analytics.
if ( isset( $conversion_count ) ) {
	$analytics_title = $settings->conversion_analytics_title;
	$analytics_text  = $settings->conversion_analytics_msg;
	$analytics_count = $conversion_count;
	$analytics_type  = 'conversion';
	if ( $display_conversion_analytics && isset( $analytics_count ) && $analytics_count > 0 ) {
		include IBX_WPFOMO_DIR . 'includes/frontend-notification-analytics.php';
		$sequence ++;
	}
}
?>
